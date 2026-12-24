<?php
/*
 * Log / edit a service record. Included by create.php and edit.php.
 * $mode       'create' | 'edit'
 * $old        submitted or saved values
 * $errors     [field => message], plus 'general'
 * $equipment  all equipment, sorted by zone
 * $types      key => label
 * $statuses   equipment status key => label
 * $today      'Y-m-d', the latest date allowed
 */
$isEdit = $mode === 'edit';
$value = fn(string $key) => htmlspecialchars((string) ($old[$key] ?? ''));
$selectedItem = (int) ($old['equipment_id'] ?? 0);
$selectedType = (string) ($old['type'] ?? '');
$selectedStatus = (string) ($old['set_status'] ?? '');
$typeHints = [
    'routine'    => 'Scheduled upkeep.',
    'repair'     => 'Fixing a fault.',
    'inspection' => 'Safety or condition check.',
];

$byZone = [];
foreach ($equipment as $item) $byZone[$item['zone_name']][] = $item;

$field = function (string $key) use ($errors): array {
    $hasError = isset($errors[$key]);
    return [
        'class' => 'eq-input' . ($hasError ? ' is-invalid' : ''),
        'aria'  => $hasError ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : '',
        'error' => $hasError ? '<p class="eq-error" id="' . $key . '-error">' . htmlspecialchars($errors[$key]) . '</p>' : '',
    ];
};
$fieldNames = ['equipment_id', 'service_date', 'description', 'performed_by', 'cost', 'set_status'];
$f = array_combine($fieldNames, array_map($field, $fieldNames));
?>

<div class="eq-page">
    <a class="eq-back" href="/portal/maintenance">← Maintenance</a>

    <div class="eq-head">
        <div>
            <h1 class="eq-title"><?= $isEdit ? 'Edit service record' : 'Log service' ?></h1>
            <p class="eq-subtitle">
                <?= $isEdit ? 'Fix a mistake in this record. The item\'s last serviced date updates to match.' : 'Record a service, repair or inspection once the work is done.' ?>
            </p>
        </div>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="eq-flash eq-flash--error" role="alert"><?= htmlspecialchars($errors['general']) ?></div>
    <?php elseif (!empty($errors)): ?>
        <div class="eq-flash eq-flash--error" role="alert">Fix the highlighted fields and save again.</div>
    <?php endif; ?>

    <form class="eq-panel eq-form" method="post" action="/portal/maintenance/<?= $isEdit ? 'update' : 'store' ?>" novalidate>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) ($old['id'] ?? 0) ?>">
        <?php endif; ?>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="equipment_id">Item</label>
                <select class="<?= $f['equipment_id']['class'] ?>" id="equipment_id" name="equipment_id" required<?= $f['equipment_id']['aria'] ?>>
                    <option value="">Choose an item</option>
                    <?php foreach ($byZone as $zoneName => $items): ?>
                        <optgroup label="<?= htmlspecialchars($zoneName) ?>">
                            <?php foreach ($items as $item): ?>
                                <option value="<?= (int) $item['id'] ?>" <?= $selectedItem === (int) $item['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($item['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
                <?= $f['equipment_id']['error'] ?: (!$equipment ? '<p class="eq-hint">No equipment yet. <a href="/portal/equipment/create">Add equipment</a> first.</p>' : '') ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="service_date">Service date</label>
                <input class="<?= $f['service_date']['class'] ?>" id="service_date" name="service_date" type="date" max="<?= htmlspecialchars($today) ?>" required
                       value="<?= $value('service_date') ?>"<?= $f['service_date']['aria'] ?>>
                <?= $f['service_date']['error'] ?>
            </div>
        </div>

        <fieldset class="eq-field eq-fieldset">
            <legend class="eq-label">Type of work</legend>
            <div class="eq-choice eq-choice--3">
                <?php foreach ($types as $key => $label): ?>
                    <label class="eq-choice__option">
                        <input type="radio" name="type" value="<?= $key ?>" <?= $selectedType === $key ? 'checked' : '' ?>>
                        <span><strong><?= htmlspecialchars($label) ?></strong> <?= htmlspecialchars($typeHints[$key] ?? '') ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <?= isset($errors['type']) ? '<p class="eq-error">' . htmlspecialchars($errors['type']) . '</p>' : '' ?>
        </fieldset>

        <div class="eq-field">
            <label class="eq-label" for="description">Work done</label>
            <textarea class="<?= $f['description']['class'] ?>" id="description" name="description" rows="3" maxlength="255" required
                      placeholder="e.g. Belt lubricated and tension adjusted"<?= $f['description']['aria'] ?>><?= $value('description') ?></textarea>
            <?= $f['description']['error'] ?>
        </div>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="performed_by">Done by <span class="eq-optional">(optional)</span></label>
                <input class="<?= $f['performed_by']['class'] ?>" id="performed_by" name="performed_by" type="text" maxlength="100"
                       value="<?= $value('performed_by') ?>" placeholder="Technician or company"<?= $f['performed_by']['aria'] ?>>
                <?= $f['performed_by']['error'] ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="cost">Cost in LKR <span class="eq-optional">(optional)</span></label>
                <input class="<?= $f['cost']['class'] ?>" id="cost" name="cost" type="text" inputmode="decimal"
                       value="<?= $value('cost') ?>" placeholder="e.g. 4500.00"<?= $f['cost']['aria'] ?>>
                <?= $f['cost']['error'] ?>
            </div>
        </div>

        <div class="eq-field">
            <label class="eq-label" for="set_status">Item status after this service</label>
            <select class="<?= $f['set_status']['class'] ?>" id="set_status" name="set_status"<?= $f['set_status']['aria'] ?>>
                <option value="">Don't change</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $selectedStatus === $key ? 'selected' : '' ?>>Mark as <?= htmlspecialchars(strtolower($label)) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $f['set_status']['error'] ?: '<p class="eq-hint">After a repair, mark it as working so it shows correctly on the Equipment page.</p>' ?>
        </div>

        <div class="eq-form-actions">
            <a class="eq-btn" href="/portal/maintenance">Cancel</a>
            <button class="eq-btn eq-btn--primary" type="submit"><?= $isEdit ? 'Save changes' : 'Log service' ?></button>
        </div>
    </form>
</div>
