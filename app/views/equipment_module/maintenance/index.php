<?php
$pageStyles = ['staff/equipment_module/_equipment'];
/*
 * Maintenance records list.
 * $records    rows from equipment_maintenance (with equipment_name, zone_name)
 * $summary    ['total', 'this_month', 'cost_month', 'cost_year']
 * $equipment  all equipment (for the item filter), sorted by zone
 * $filters    ['search', 'equipment_id', 'type']
 * $types      key => label
 * $flash      ['type' => 'success|error', 'message' => ...] or null
 */
$isFiltered = $filters['search'] !== '' || $filters['equipment_id'] > 0 || isset($types[$filters['type']]);
$money = fn($amount) => 'LKR ' . number_format((float) $amount, 2);

$selectedItem = null;
foreach ($equipment as $item) {
    if ((int) $item['id'] === $filters['equipment_id']) $selectedItem = $item;
}
$byZone = [];
foreach ($equipment as $item) $byZone[$item['zone_name']][] = $item;

$addUrl = '/portal/maintenance/create' . ($selectedItem ? '?equipment=' . (int) $selectedItem['id'] : '');
?>

<div class="eq-page">
    <?php if (!empty($flash)): ?>
        <div class="eq-flash eq-flash--<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="eq-head">
        <div>
            <h1 class="eq-title"><?= $selectedItem ? 'Service history: ' . htmlspecialchars($selectedItem['name']) : 'Maintenance' ?></h1>
            <p class="eq-subtitle">
                <?= $selectedItem
                    ? htmlspecialchars($selectedItem['zone_name']) . '. Every service, repair and inspection logged for this item.'
                    : 'Services, repairs and inspections. Logging one updates the item\'s last serviced date.' ?>
            </p>
        </div>
        <?php if ($equipment): ?>
            <a class="eq-btn eq-btn--primary" href="<?= $addUrl ?>">Log service</a>
        <?php endif; ?>
    </div>

    <section class="eq-stats" aria-label="Maintenance summary">
        <div class="eq-stat">
            <p class="eq-stat__label">Records</p>
            <p class="eq-stat__value"><?= $summary['total'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Services this month</p>
            <p class="eq-stat__value"><?= $summary['this_month'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Spent this month</p>
            <p class="eq-stat__value"><span class="eq-stat__unit">LKR</span> <?= number_format($summary['cost_month'], 0) ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Spent this year</p>
            <p class="eq-stat__value"><span class="eq-stat__unit">LKR</span> <?= number_format($summary['cost_year'], 0) ?></p>
        </div>
    </section>

    <section class="eq-panel">
        <?php if (!$equipment): ?>
            <p class="eq-empty">
                There's no equipment to service yet. <a href="/portal/equipment/create">Add equipment</a> first.
            </p>
        <?php else: ?>
            <form class="eq-toolbar" method="get" action="/portal/maintenance" role="search">
                <input class="eq-input eq-search" type="search" name="search" value="<?= htmlspecialchars($filters['search']) ?>"
                       placeholder="Search work done, technician or item" aria-label="Search maintenance records">
                <select class="eq-input eq-filter" name="equipment" aria-label="Filter by item" onchange="this.form.submit()">
                    <option value="">All equipment</option>
                    <?php foreach ($byZone as $zoneName => $items): ?>
                        <optgroup label="<?= htmlspecialchars($zoneName) ?>">
                            <?php foreach ($items as $item): ?>
                                <option value="<?= (int) $item['id'] ?>" <?= $filters['equipment_id'] === (int) $item['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($item['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
                <select class="eq-input eq-filter" name="type" aria-label="Filter by type" onchange="this.form.submit()">
                    <option value="">All types</option>
                    <?php foreach ($types as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $filters['type'] === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="eq-btn" type="submit">Search</button>
                <?php if ($isFiltered): ?>
                    <a class="eq-clear" href="/portal/maintenance">Clear</a>
                <?php endif; ?>
            </form>

            <?php if (empty($records)): ?>
                <p class="eq-empty">
                    <?php if ($selectedItem && $filters['search'] === '' && $filters['type'] === ''): ?>
                        No services logged for this item yet. <a href="<?= $addUrl ?>">Log the first one</a>.
                    <?php elseif ($isFiltered): ?>
                        No records match your search.
                    <?php else: ?>
                        No services logged yet. Log one each time a machine is serviced, repaired or inspected.
                    <?php endif; ?>
                </p>
            <?php else: ?>
                <div class="eq-table-wrap">
                    <table class="eq-table">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Item</th>
                                <th scope="col">Type</th>
                                <th scope="col">Work done</th>
                                <th scope="col" class="eq-num">Cost</th>
                                <th scope="col" class="eq-actions-col"><span class="eq-visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $record): ?>
                                <?php $label = $record['equipment_name'] . ' on ' . date('M j, Y', strtotime($record['service_date'])); ?>
                                <tr>
                                    <td class="eq-nowrap"><?= date('M j, Y', strtotime($record['service_date'])) ?></td>
                                    <td>
                                        <p class="eq-name"><?= htmlspecialchars($record['equipment_name']) ?></p>
                                        <p class="eq-sub"><?= htmlspecialchars($record['zone_name']) ?></p>
                                    </td>
                                    <td class="eq-nowrap"><?= htmlspecialchars($types[$record['type']] ?? $record['type']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($record['description']) ?>
                                        <?php if (!empty($record['performed_by'])): ?>
                                            <p class="eq-sub">By <?= htmlspecialchars($record['performed_by']) ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="eq-num eq-nowrap">
                                        <?= $record['cost'] !== null ? $money($record['cost']) : '<span class="eq-status--muted">None</span>' ?>
                                    </td>
                                    <td class="eq-actions-col">
                                        <div class="eq-actions">
                                            <a class="eq-btn eq-btn--sm" href="/portal/maintenance/edit?id=<?= (int) $record['id'] ?>"
                                               aria-label="Edit service record for <?= htmlspecialchars($label) ?>">Edit</a>
                                            <form method="post" action="/portal/maintenance/delete" class="eq-delete-form"
                                                  data-item-name="<?= htmlspecialchars($label) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $record['id'] ?>">
                                                <button type="submit" class="eq-btn eq-btn--sm eq-btn--danger-text"
                                                        aria-label="Delete service record for <?= htmlspecialchars($label) ?>">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="eq-footer">Showing <?= count($records) ?> of <?= $summary['total'] ?> record<?= $summary['total'] === 1 ? '' : 's' ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<dialog class="eq-dialog" id="eq-delete-dialog" aria-labelledby="eq-delete-title">
    <h2 class="eq-dialog__title" id="eq-delete-title">Delete service record?</h2>
    <p class="eq-dialog__text">
        The record for <strong id="eq-delete-name">this service</strong> will be removed for good.
        The item's last serviced date moves back to its previous service.
    </p>
    <div class="eq-dialog__actions">
        <button type="button" class="eq-btn" id="eq-delete-cancel">Cancel</button>
        <button type="button" class="eq-btn eq-btn--danger" id="eq-delete-confirm">Delete record</button>
    </div>
</dialog>

<script src="/assets/js/equipment-delete.js"></script>
