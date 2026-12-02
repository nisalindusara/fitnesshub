<?php
$pageStyles = ['staff/class_pt_module/classes/_classes', 'staff/class_pt_module/classes/show'];
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<section class="cls-page">
    <div class="cls-breadcrumb"><a href="/portal/classes">Classes</a> / <strong><?= $e($class['name']) ?></strong></div>
    <div class="cls-head"><div><h1><?= $e($class['name']) ?></h1><p>Class Details</p></div><div class="cls-actions"><a href="/portal/classes/create?id=<?= (int)$class['id'] ?>" class="cls-btn">Edit Class</a></div></div>
    <div class="cls-card">
        <?php if ($class['has_image']): ?><img src="/portal/classes/image?id=<?= (int)$class['id'] ?>" alt="Class photo" style="max-width:250px;max-height:160px;object-fit:contain;margin-bottom:16px"><?php endif; ?>
        <div class="cls-details">
            <div><span>Class Name</span><strong><?= $e($class['name']) ?></strong></div>
            <div><span>Default Capacity</span><strong><?= (int)$class['capacity'] ?> participants</strong></div>
            <div><span>Duration</span><strong><?= (int)$class['duration'] ?> minutes</strong></div>
            <div><span>Status</span><strong><?= $e(ucfirst(strtolower($class['status']))) ?></strong></div>
        </div>
        <p><?= $e($class['category']) ?> · <?= $e($class['difficulty']) ?></p>
        <div class="cls-description"><span>Description</span><p><?= nl2br($e($class['description'])) ?></p></div>
    </div>
    <h2 class="cls-section-title">Upcoming Sessions</h2>
    <p>Scheduling controls will be enabled once instructor, hall and leave conflict validation are integrated.</p>
    <div class="cls-table-wrap" style="overflow-x:auto"><table class="cls-table"><thead><tr><th>Date</th><th>Time</th><th>Instructor</th><th>Hall</th><th>Booked / Capacity</th><th>Status</th></tr></thead><tbody>
        <?php if (!$sessions): ?><tr><td colspan="6">No upcoming sessions.</td></tr><?php endif; ?>
        <?php foreach ($sessions as $session): ?><tr>
            <td><?= $e($session['session_date']) ?></td><td><?= $e(substr($session['start_time'],0,5)) ?> – <?= $e(substr($session['end_time'],0,5)) ?></td>
            <td><?= $e($session['instructor']) ?></td><td><?= $e($session['hall']) ?></td><td><?= (int)$session['booked'] ?> / <?= (int)$session['capacity'] ?></td><td><?= $e($session['status']) ?></td>
        </tr><?php endforeach; ?>
    </tbody></table></div>
</section>
