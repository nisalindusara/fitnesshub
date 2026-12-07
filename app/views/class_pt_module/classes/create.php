<?php
$pageStyles = ['staff/class_pt_module/classes/_classes', 'staff/class_pt_module/classes/create'];
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$editing = isset($class['id']);
?>
<section class="cls-page">
    <div class="cls-breadcrumb"><a href="/portal/classes">Classes</a> / <strong><?= $editing ? 'Edit Class' : 'Add New Class' ?></strong></div>
    <h1 class="cls-title"><?= $editing ? 'Edit Class' : 'Add New Class' ?></h1>
    <p>Define the class here. Instructors, halls and dates are assigned when scheduling a session.</p>
    <?php if ($error): ?><p role="alert" class="cls-card"><?= $e($error) ?></p><?php endif; ?>
    <form class="cls-form-layout" method="post" action="/portal/classes/save" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int)$class['id'] ?>"><?php endif; ?>
        <div class="cls-card">
            <div class="cls-field"><label for="class-name">Class Name *</label><input id="class-name" name="name" required maxlength="120" value="<?= $e($class['name']) ?>" placeholder="e.g. Morning Vinyasa Flow"></div>
            <div class="cls-grid-2">
                <div class="cls-field"><label for="category">Category *</label><select id="category" name="category" required><?php foreach (ClassDefinitionService::CATEGORIES as $category): ?><option <?= $category===$class['category']?'selected':'' ?>><?= $e($category) ?></option><?php endforeach; ?></select></div>
                <div class="cls-field"><label for="difficulty">Difficulty Level *</label><select id="difficulty" name="difficulty" required><?php foreach (ClassDefinitionService::LEVELS as $level): ?><option <?= $level===$class['difficulty']?'selected':'' ?>><?= $e($level) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="cls-field"><label for="description">Description</label><textarea id="description" name="description" rows="5" maxlength="4000"><?= $e($class['description']) ?></textarea></div>
            <div class="cls-field"><label for="photo">Class Photo (optional)</label>
                <?php if (!empty($class['has_image'])): ?><img src="/portal/classes/image?id=<?= (int)$class['id'] ?>" alt="Current class photo" style="max-width:220px;max-height:140px;object-fit:contain;display:block;margin-bottom:8px"><?php endif; ?>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"><small>JPEG, PNG or WebP, up to 5 MB. Leave empty to keep the current photo.</small>
            </div>
        </div>
        <div>
            <div class="cls-card">
                <h2>Default session settings</h2>
                <div class="cls-field"><label for="capacity">Default Capacity *</label><input id="capacity" name="capacity" type="number" min="1" max="1000" required value="<?= $e($class['capacity']) ?>"></div>
                <div class="cls-field"><label for="duration">Default Duration (minutes) *</label><input id="duration" name="duration" type="number" min="1" max="720" required value="<?= $e($class['duration']) ?>"></div>
                <small>These are defaults for future sessions; editing them does not modify existing sessions.</small>
            </div>
            <div class="cls-actions"><a class="cls-btn" style="display:inline-flex;align-items:center;text-decoration:none" href="/portal/classes">Discard</a><button type="submit" class="cls-btn cls-primary">Save Class</button></div>
        </div>
    </form>
</section>
