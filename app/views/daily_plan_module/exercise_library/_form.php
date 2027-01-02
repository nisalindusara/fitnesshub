<?php
/*
 * Add / edit an exercise. Included by create.php and edit.php.
 * $mode             'create' | 'edit'
 * $old              submitted or saved values (name, muscle_group, equipment, id, plan_count)
 * $errors           [field => message]
 * $muscleOptions    list of muscle groups
 * $equipmentOptions list of equipment
 */
$isEdit = $mode === 'edit';
$planCount = (int) ($old['plan_count'] ?? 0);

$field = function (string $key) use ($errors): array {
    $hasError = isset($errors[$key]);
    return [
        'class' => 'eq-input' . ($hasError ? ' is-invalid' : ''),
        'aria'  => $hasError ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : '',
        'error' => $hasError ? '<p class="eq-error" id="' . $key . '-error">' . htmlspecialchars($errors[$key]) . '</p>' : '',
    ];
};
$f = array_combine(['name', 'muscle_group', 'equipment'], array_map($field, ['name', 'muscle_group', 'equipment']));
?>

<div class="eq-page">
    <a class="eq-back" href="/portal/exercises">← Exercise library</a>

    <div class="eq-head">
        <div>
            <h1 class="eq-title"><?= $isEdit ? 'Edit exercise' : 'Add exercise' ?></h1>
            <p class="eq-subtitle">
                <?php if ($isEdit && $planCount > 0): ?>
                    Used in <?= $planCount ?> current plan<?= $planCount === 1 ? '' : 's' ?>. Changes show in those plans straight away.
                <?php elseif ($isEdit): ?>
                    Not used in any current plan yet.
                <?php else: ?>
                    Every instructor can pick it for their clients' plans once it's added.
                <?php endif; ?>
            </p>
        </div>
    </div>

    <?php if ($errors): ?>
        <div class="eq-flash eq-flash--error" role="alert">Fix the highlighted fields and save again.</div>
    <?php endif; ?>

    <form class="eq-panel eq-form" method="post" action="/portal/exercises/<?= $isEdit ? 'update' : 'store' ?>" novalidate>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) ($old['id'] ?? 0) ?>">
        <?php endif; ?>

        <div class="eq-field">
            <label class="eq-label" for="name">Name</label>
            <input class="<?= $f['name']['class'] ?>" id="name" name="name" type="text" maxlength="100" required
                   value="<?= htmlspecialchars((string) ($old['name'] ?? '')) ?>" placeholder="e.g. Romanian deadlift"<?= $f['name']['aria'] ?>>
            <?= $f['name']['error'] ?>
        </div>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="muscle_group">Muscle group</label>
                <select class="<?= $f['muscle_group']['class'] ?>" id="muscle_group" name="muscle_group" required<?= $f['muscle_group']['aria'] ?>>
                    <option value="">Choose a muscle group</option>
                    <?php foreach ($muscleOptions as $muscle): ?>
                        <option value="<?= htmlspecialchars($muscle) ?>" <?= ($old['muscle_group'] ?? '') === $muscle ? 'selected' : '' ?>><?= htmlspecialchars($muscle) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $f['muscle_group']['error'] ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="equipment">Equipment</label>
                <select class="<?= $f['equipment']['class'] ?>" id="equipment" name="equipment" required<?= $f['equipment']['aria'] ?>>
                    <option value="">Choose the equipment</option>
                    <?php foreach ($equipmentOptions as $equipment): ?>
                        <option value="<?= htmlspecialchars($equipment) ?>" <?= ($old['equipment'] ?? '') === $equipment ? 'selected' : '' ?>><?= htmlspecialchars($equipment) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $f['equipment']['error'] ?>
            </div>
        </div>

        <div class="eq-form-actions">
            <a class="eq-btn" href="/portal/exercises">Cancel</a>
            <button class="eq-btn eq-btn--primary" type="submit"><?= $isEdit ? 'Save changes' : 'Add exercise' ?></button>
        </div>
    </form>
</div>
