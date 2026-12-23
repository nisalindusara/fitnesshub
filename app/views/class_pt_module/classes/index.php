<?php
$pageStyles = ['staff/class_pt_module/classes/_classes', 'staff/class_pt_module/classes/index'];
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<section class="cls-page">
    <div class="cls-breadcrumb">Classes / <strong>Class Management</strong></div>
    <div class="cls-head">
        <div><h1>Classes</h1><p>Manage available group fitness classes.</p></div>
        <a href="/portal/classes/create" class="cls-btn cls-btn-primary">+ Add Class</a>
    </div>
    <?php if ($flash): ?><p role="status"><?= $e($flash) ?></p><?php endif; ?>
    <form class="cls-toolbar" method="get" action="/portal/classes" style="flex-wrap:wrap">
        <input type="search" name="q" class="cls-search" aria-label="Search classes" placeholder="Search classes..." value="<?= $e($search) ?>" maxlength="120">
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <select name="status" class="cls-select" aria-label="Filter by status">
                <option value="">All Statuses</option>
                <option value="ACTIVE" <?= $status==='ACTIVE'?'selected':'' ?>>Active</option>
                <option value="INACTIVE" <?= $status==='INACTIVE'?'selected':'' ?>>Inactive</option>
            </select>
            <button class="cls-btn" type="submit">Filter</button><a class="cls-btn" href="/portal/classes">Clear</a>
        </div>
    </form>
    <div class="cls-table-wrap" style="overflow-x:auto">
        <table class="cls-table"><thead><tr><th>Class Name</th><th>Description</th><th>Capacity</th><th>Duration</th><th>Status</th><th>Actions</th></tr></thead><tbody>
            <?php if (!$classes): ?><tr><td colspan="6">No classes found. Add a class or change your filters.</td></tr><?php endif; ?>
            <?php foreach ($classes as $class): ?>
                <tr>
                    <td><strong><?= $e($class['name']) ?></strong><br><small><?= $e($class['category']) ?> · <?= $e($class['difficulty']) ?></small></td>
                    <td><?= $e($class['description']) ?></td><td><?= (int)$class['capacity'] ?></td><td><?= (int)$class['duration'] ?> min</td>
                    <td><span class="cls-badge <?= $class['status']==='ACTIVE'?'cls-active':'cls-inactive' ?>"><?= $e(ucfirst(strtolower($class['status']))) ?></span></td>
                    <td class="cls-actions">
                        <a href="/portal/classes/show?id=<?= (int)$class['id'] ?>" class="cls-view">View</a>
                        <a href="/portal/classes/create?id=<?= (int)$class['id'] ?>" class="cls-edit">Edit</a>
                        <form method="post" action="/portal/classes/status" style="display:inline">
                            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>"><input type="hidden" name="id" value="<?= (int)$class['id'] ?>">
                            <input type="hidden" name="status" value="<?= $class['status']==='ACTIVE'?'INACTIVE':'ACTIVE' ?>">
                            <button type="submit" class="<?= $class['status']==='ACTIVE'?'cls-danger':'cls-success' ?>" style="border:0;background:none;cursor:pointer;font:inherit;padding:0"><?= $class['status']==='ACTIVE'?'Deactivate':'Activate' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody></table>
    </div>
</section>
