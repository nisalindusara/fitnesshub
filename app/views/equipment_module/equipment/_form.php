<?php
/*
 * Add / edit form for a piece of equipment. Included by create.php and edit.php.
 * $mode        'create' | 'edit'
 * $old         submitted or saved values
 * $errors      [field => message], plus 'general'
 * $zones       all facility zones
 * $categories  key => label
 * $statuses    key => label
 * $today       'Y-m-d', the latest date allowed
 */
$isEdit = $mode === 'edit';
$value = fn(string $key) => htmlspecialchars((string) ($old[$key] ?? ''));
$selectedZone = (int) ($old['zone_id'] ?? 0);
$selectedStatus = isset($statuses[$old['status'] ?? '']) ? $old['status'] : 'working';
$statusHints = [
    'working'       => 'In use and safe.',
    'needs_service' => 'Still usable; book a technician.',
    'out_of_order'  => 'Taped off. Members must not use it.',
];

$field = function (string $key) use ($errors): array {
    $hasError = isset($errors[$key]);
    return [
        'class' => 'eq-input' . ($hasError ? ' is-invalid' : ''),
        'aria'  => $hasError ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : '',
        'error' => $hasError ? '<p class="eq-error" id="' . $key . '-error">' . htmlspecialchars($errors[$key]) . '</p>' : '',
    ];
};
$fieldNames = ['name', 'category', 'zone_id', 'brand', 'purchase_date', 'last_serviced', 'notes'];
$f = array_combine($fieldNames, array_map($field, $fieldNames));
?>

<div class="eq-page">
    <a class="eq-back" href="/portal/equipment">← Equipment</a>

    <div class="eq-head">
        <div>
            <h1 class="eq-title"><?= $isEdit ? 'Edit equipment' : 'Add equipment' ?></h1>
            <p class="eq-subtitle">
                <?= $isEdit ? 'Update this item, or change its status when it breaks or gets fixed.' : 'Add a machine or piece of gear and the zone it sits in.' ?>
            </p>
        </div>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="eq-flash eq-flash--error" role="alert"><?= htmlspecialchars($errors['general']) ?></div>
    <?php elseif (!empty($errors)): ?>
        <div class="eq-flash eq-flash--error" role="alert">Fix the highlighted fields and save again.</div>
    <?php endif; ?>

    <form class="eq-panel eq-form" method="post" action="/portal/equipment/<?= $isEdit ? 'update' : 'store' ?>" novalidate>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) ($old['id'] ?? 0) ?>">
        <?php endif; ?>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="name">Name</label>
                <input class="<?= $f['name']['class'] ?>" id="name" name="name" type="text" maxlength="100" required
                       value="<?= $value('name') ?>" placeholder="e.g. Treadmill #3"<?= $f['name']['aria'] ?>>
                <?= $f['name']['error'] ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="brand">Brand <span class="eq-optional">(optional)</span></label>
                <input class="<?= $f['brand']['class'] ?>" id="brand" name="brand" type="text" maxlength="60"
                       value="<?= $value('brand') ?>" placeholder="e.g. Life Fitness"<?= $f['brand']['aria'] ?>>
                <?= $f['brand']['error'] ?>
            </div>
        </div>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="category">Category</label>
                <select class="<?= $f['category']['class'] ?>" id="category" name="category" required<?= $f['category']['aria'] ?>>
                    <option value="">Choose a category</option>
                    <?php foreach ($categories as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($old['category'] ?? '') === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $f['category']['error'] ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="zone_id">Zone</label>
                <select class="<?= $f['zone_id']['class'] ?>" id="zone_id" name="zone_id" required<?= $f['zone_id']['aria'] ?>>
                    <option value="">Choose a zone</option>
                    <?php foreach ($zones as $zone): ?>
                        <option value="<?= (int) $zone['id'] ?>" <?= $selectedZone === (int) $zone['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($zone['name'] . ($zone['status'] === 'closed' ? ' (closed)' : '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= $f['zone_id']['error'] ?: (!$zones ? '<p class="eq-hint">No zones yet. <a href="/portal/facility-zones/create">Add a zone</a> first.</p>' : '') ?>
            </div>
        </div>

        <div class="eq-grid-2">
            <div class="eq-field">
                <label class="eq-label" for="purchase_date">Purchase date <span class="eq-optional">(optional)</span></label>
                <input class="<?= $f['purchase_date']['class'] ?>" id="purchase_date" name="purchase_date" type="date" max="<?= htmlspecialchars($today) ?>"
                       value="<?= $value('purchase_date') ?>"<?= $f['purchase_date']['aria'] ?>>
                <?= $f['purchase_date']['error'] ?>
            </div>

            <div class="eq-field">
                <label class="eq-label" for="last_serviced">Last serviced <span class="eq-optional">(optional)</span></label>
                <input class="<?= $f['last_serviced']['class'] ?>" id="last_serviced" name="last_serviced" type="date" max="<?= htmlspecialchars($today) ?>"
                       value="<?= $value('last_serviced') ?>"<?= $f['last_serviced']['aria'] ?>>
                <?= $f['last_serviced']['error'] ?: '<p class="eq-hint">Only for a service before it was logged in Maintenance.</p>' ?>
            </div>
        </div>

        <fieldset class="eq-field eq-fieldset">
            <legend class="eq-label">Status</legend>
            <div class="eq-choice eq-choice--3">
                <?php foreach ($statuses as $key => $label): ?>
                    <label class="eq-choice__option">
                        <input type="radio" name="status" value="<?= $key ?>" <?= $selectedStatus === $key ? 'checked' : '' ?>>
                        <span><strong><?= htmlspecialchars($label) ?></strong> <?= htmlspecialchars($statusHints[$key] ?? '') ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <?= isset($errors['status']) ? '<p class="eq-error">' . htmlspecialchars($errors['status']) . '</p>' : '' ?>
        </fieldset>

        <div class="eq-field">
            <label class="eq-label" for="notes">Notes <span class="eq-optional">(optional)</span></label>
            <textarea class="<?= $f['notes']['class'] ?>" id="notes" name="notes" rows="3" maxlength="255"
                      placeholder="e.g. Left cable frayed, taped off until replaced"<?= $f['notes']['aria'] ?>><?= $value('notes') ?></textarea>
            <?= $f['notes']['error'] ?>
        </div>

        <div class="eq-form-actions">
            <a class="eq-btn" href="/portal/equipment">Cancel</a>
            <button class="eq-btn eq-btn--primary" type="submit"><?= $isEdit ? 'Save changes' : 'Add equipment' ?></button>
        </div>
    </form>
</div>
