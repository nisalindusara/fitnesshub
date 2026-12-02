-- Additive migration. Run once on the existing FitnessHub database; no data is deleted.
-- Prerequisites: users and work_sessions from the work schedule module.
CREATE TABLE IF NOT EXISTS classes (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(40) NOT NULL,
    difficulty ENUM('All Levels','Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'All Levels',
    capacity SMALLINT UNSIGNED NOT NULL,
    duration SMALLINT UNSIGNED NOT NULL,
    status ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    image_mime VARCHAR(32) DEFAULT NULL,
    image_data MEDIUMBLOB DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id), UNIQUE KEY uq_class_name (name),
    CONSTRAINT chk_class_capacity CHECK (capacity > 0),
    CONSTRAINT chk_class_duration CHECK (duration > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS halls (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    capacity SMALLINT UNSIGNED NOT NULL,
    status ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    PRIMARY KEY (id), UNIQUE KEY uq_hall_name (name),
    CONSTRAINT chk_hall_capacity CHECK (capacity > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Instructor, date, time and recurrence are authoritative in work_sessions.
-- RESTRICT deliberately prevents old work/leave code from deleting linked sessions.
-- Before enabling scheduling, stage 3/4 must implement class-aware cancellation.
CREATE TABLE IF NOT EXISTS class_sessions (
    id INT NOT NULL AUTO_INCREMENT,
    class_id INT NOT NULL,
    work_session_id INT NOT NULL,
    hall_id INT NOT NULL,
    capacity SMALLINT UNSIGNED NOT NULL,
    status ENUM('SCHEDULED','CANCELLED','COMPLETED') NOT NULL DEFAULT 'SCHEDULED',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id), UNIQUE KEY uq_class_work_session (work_session_id),
    KEY idx_class_sessions_class (class_id,status),
    KEY idx_class_sessions_hall (hall_id,status),
    CONSTRAINT chk_session_capacity CHECK (capacity > 0),
    CONSTRAINT fk_cs_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE RESTRICT,
    CONSTRAINT fk_cs_work_session FOREIGN KEY (work_session_id) REFERENCES work_sessions(id) ON DELETE RESTRICT,
    CONSTRAINT fk_cs_hall FOREIGN KEY (hall_id) REFERENCES halls(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS class_bookings (
    id INT NOT NULL AUTO_INCREMENT,
    class_session_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('CONFIRMED','CANCELLED') NOT NULL DEFAULT 'CONFIRMED',
    attendance_status ENUM('NOT_MARKED','PRESENT','ABSENT') NOT NULL DEFAULT 'NOT_MARKED',
    booked_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id), UNIQUE KEY uq_class_booking (class_session_id,user_id),
    KEY idx_cb_user_status (user_id,status),
    CONSTRAINT fk_cb_session FOREIGN KEY (class_session_id) REFERENCES class_sessions(id) ON DELETE RESTRICT,
    CONSTRAINT fk_cb_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
