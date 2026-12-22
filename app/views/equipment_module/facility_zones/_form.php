<?php
/*
 * Add / edit form for a facility zone. Included by create.php and edit.php.
 * $mode         'create' | 'edit'
 * $old          submitted or saved values (name, location, capacity, description, status, id)
 * $errors       [field => message], plus 'general'
 * $maxCapacity  int
 */
$isEdit = $mode === 'edit';
$value = fn(string $key, $default = '') => htmlspecialchars((string) ($old[$key] ?? $default));
$status = ($old['status'] ?? 'open') === 'closed' ? 'closed' : 'open';

$field = function (string $key) use ($errors): array {
    $hasError = isset($errors[$key]);
    return [
        'class' => 'eq-input' . ($hasError ? ' is-invalid' : ''),
        'aria'  => $hasError ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : '',
        'error' => $hasError ? '<p class="eq-error" id="' . $key . '-error">' . htmlspecialchars($errors[$key]) . '</p>' : '',
    ];
};
$name = $field('name');
$location = $field('location');
$capacity = $field('capacity');
$description = $field('description');
?>

<div class="eq-page">
    <a class="eq-back" href="/portal/facility-zones">← Facility zones</a>

    <div class="eq-head">
        <div>
            <h1 class="eq-title"><?= $isEdit ? 'Edit zone' : 'Add zone' ?></h1>
            <p class="eq-subtitle">
                <?= $isEdit ? 'Update the details of this area of the gym.' : 'Add an area of the gym, such as a studio or the free weights floor.' ?>
            </p>
        </div>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="eq-flash eq-flash--error" role="alert"><?= htmlspecialchars($errors['general']) ?></div>
    <?php elseif (!empty($errors)): ?>
        <div class="eq-flash eq-flash--error" role="alert">Fix the highlighted fields and save again.</div>
    <?php endif; ?>

    <form class="eq-panel eq-form" method="post" action="/portal/facility-zones/<?= $isEdit ? 'update' : 'store' ?>" novalidate>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) ($old['id'] ?? 0) ?>">
        <?php endif; ?>

        <div class="eq-field">
            <label class="eq-label" for="name">Zone name</label>
            <input class="<?= $name['class'] ?>" id="name" name="name" type="text" maxlength="60" required
                   value="<?= $value('name') ?>" placeholder="e.g. Cardio zone"<?= $name['aria'] ?>>
            <?= $name['error'] ?>
        </div>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="location">Location</label>
                <input class="<?= $location['class'] ?>" id="location" name="location" type="text" maxlength="100" required
                       value="<?= $value('location') ?>" placeholder="e.g. Ground floor, east"<?= $location['aria'] ?>>
                <?= $location['error'] ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="capacity">Capacity</label>
                <input class="<?= $capacity['class'] ?>" id="capacity" name="capacity" type="number" min="1" max="<?= (int) $maxCapacity ?>" step="1" required
                       value="<?= $value('capacity') ?>" placeholder="e.g. 25"<?= $capacity['aria'] ?>>
                <?= $capacity['error'] ?: '<p class="eq-hint">Most people the zone holds at once.</p>' ?>
            </div>
        </div>

        <div class="eq-field">
            <label class="eq-label" for="description">Description <span class="eq-optional">(optional)</span></label>
            <textarea class="<?= $description['class'] ?>" id="description" name="description" rows="3" maxlength="255"
                      placeholder="What's in this zone"<?= $description['aria'] ?>><?= $value('description') ?></textarea>
            <?= $description['error'] ?>
        </div>

        <fieldset class="eq-field eq-fieldset">
            <legend class="eq-label">Status</legend>
            <div class="eq-choice">
                <label class="eq-choice__option">
                    <input type="radio" name="status" value="open" <?= $status === 'open' ? 'checked' : '' ?>>
                    <span><strong>Open</strong> Members can use it.</span>
                </label>
                <label class="eq-choice__option">
                    <input type="radio" name="status" value="closed" <?= $status === 'closed' ? 'checked' : '' ?>>
                    <span><strong>Closed</strong> Under repair or not in use. It stays listed.</span>
                </label>
            </div>
            <?= isset($errors['status']) ? '<p class="eq-error">' . htmlspecialchars($errors['status']) . '</p>' : '' ?>
        </fieldset>

        <div class="eq-form-actions">
            <a class="eq-btn" href="/portal/facility-zones">Cancel</a>
            <button class="eq-btn eq-btn--primary" type="submit"><?= $isEdit ? 'Save changes' : 'Add zone' ?></button>
        </div>
    </form>
</div>
