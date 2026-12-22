<?php

class FitnessClass extends Model
{
    private const FIELDS = 'id, name, description, category, difficulty, capacity, duration, status, (image_data IS NOT NULL) AS has_image';

    public function all(string $search = '', string $status = ''): array
    {
        $sql = 'SELECT ' . self::FIELDS . ' FROM classes WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (name LIKE ? OR description LIKE ? OR category LIKE ?)';
            $params = array_fill(0, 3, '%' . $search . '%');
        }
        if ($status !== '') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $stmt = $this->db->prepare($sql . ' ORDER BY name, id');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT ' . self::FIELDS . ' FROM classes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function image(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT image_mime, image_data FROM classes WHERE id = ? AND image_data IS NOT NULL');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function save(?int $id, array $data, ?array $image): int
    {
        $this->db->beginTransaction();
        try {
            $fields = ['name','description','category','difficulty','capacity','duration'];
            $values = array_map(fn($key) => $data[$key], $fields);
            if ($id === null) {
                $stmt = $this->db->prepare('INSERT INTO classes (name,description,category,difficulty,capacity,duration) VALUES (?,?,?,?,?,?)');
                $stmt->execute($values);
                $id = (int) $this->db->lastInsertId();
            } else {
                $stmt = $this->db->prepare('SELECT id FROM classes WHERE id = ? FOR UPDATE');
                $stmt->execute([$id]);
                if (!$stmt->fetchColumn()) throw new InvalidArgumentException('Class not found.');
                $this->db->prepare('UPDATE classes SET name=?,description=?,category=?,difficulty=?,capacity=?,duration=? WHERE id=?')->execute([...$values, $id]);
            }
            if ($image !== null) {
                $stmt = $this->db->prepare('UPDATE classes SET image_mime=?, image_data=? WHERE id=?');
                $stmt->bindValue(1, $image['mime']);
                $stmt->bindValue(2, $image['data'], PDO::PARAM_LOB);
                $stmt->bindValue(3, $id, PDO::PARAM_INT);
                $stmt->execute();
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            if ($e instanceof PDOException && (int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw new InvalidArgumentException('A class with that name already exists.');
            }
            throw $e;
        }
    }

    public function setStatus(int $id, string $status): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id FROM classes WHERE id=? FOR UPDATE');
            $stmt->execute([$id]);
            if (!$stmt->fetchColumn()) throw new InvalidArgumentException('Class not found.');
            if ($status === 'INACTIVE') {
                $stmt = $this->db->prepare("SELECT cs.id FROM class_sessions cs JOIN work_sessions ws ON ws.id=cs.work_session_id WHERE cs.class_id=? AND cs.status='SCHEDULED' AND ws.session_date >= ? LIMIT 1 FOR UPDATE");
                $stmt->execute([$id, (new DateTimeImmutable('today', new DateTimeZone('Asia/Colombo')))->format('Y-m-d')]);
                if ($stmt->fetchColumn()) throw new InvalidArgumentException('Cancel or complete upcoming sessions before deactivating this class.');
            }
            $this->db->prepare('UPDATE classes SET status=? WHERE id=?')->execute([$status,$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function upcoming(int $id): array
    {
        $stmt = $this->db->prepare("SELECT cs.id, ws.session_date, ws.start_time, ws.end_time, CONCAT(u.first_name,' ',u.last_name) AS instructor, h.name AS hall, cs.capacity, cs.status,
            (SELECT COUNT(*) FROM class_bookings b WHERE b.class_session_id=cs.id AND b.status='CONFIRMED') AS booked
            FROM class_sessions cs JOIN work_sessions ws ON ws.id=cs.work_session_id JOIN users u ON u.id=ws.instructor_id JOIN halls h ON h.id=cs.hall_id
            WHERE cs.class_id=? AND ws.session_date >= ? ORDER BY ws.session_date, ws.start_time, cs.id");
        $stmt->execute([$id,(new DateTimeImmutable('today',new DateTimeZone('Asia/Colombo')))->format('Y-m-d')]);
        return $stmt->fetchAll();
    }
}
