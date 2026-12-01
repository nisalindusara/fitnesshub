<?php
$pageStyles = ['staff/equipment_module/_equipment'];
/*
 * Equipment list.
 * $items       rows from equipment (with zone_name)
 * $summary     ['total', 'zones', 'working', 'needs_service', 'out_of_order']
 * $zones       all facility zones (for the zone filter)
 * $filters     ['search', 'zone_id', 'category', 'status']
 * $categories  key => label
 * $statuses    key => label
 * $flash       ['type' => 'success|error', 'message' => ...] or null
 */
$isFiltered = $filters['search'] !== '' || $filters['zone_id'] > 0
    || isset($categories[$filters['category']]) || isset($statuses[$filters['status']]);
$statusTone = ['working' => 'good', 'needs_service' => 'warn', 'out_of_order' => 'bad'];
$formatDate = fn(?string $date) => $date ? date('M j, Y', strtotime($date)) : null;
?>

<div class="eq-page">
    <?php if (!empty($flash)): ?>
        <div class="eq-flash eq-flash--<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="eq-head">
        <div>
            <h1 class="eq-title">Equipment</h1>
            <p class="eq-subtitle">Machines and gear on the floor, where they are, and their service status.</p>
        </div>
        <?php if ($zones): ?>
            <a class="eq-btn eq-btn--primary" href="/portal/equipment/create">Add equipment</a>
        <?php endif; ?>
    </div>

    <section class="eq-stats" aria-label="Equipment summary">
        <div class="eq-stat">
            <p class="eq-stat__label">Total items</p>
            <p class="eq-stat__value"><?= $summary['total'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Working</p>
            <p class="eq-stat__value"><?= $summary['working'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Needs service</p>
            <p class="eq-stat__value"><?= $summary['needs_service'] ?></p>
        </div>
        <div class="eq-stat<?= $summary['out_of_order'] > 0 ? ' eq-stat--alert' : '' ?>">
            <p class="eq-stat__label">Out of order</p>
            <p class="eq-stat__value"><?= $summary['out_of_order'] ?></p>
        </div>
    </section>

    <section class="eq-panel">
        <?php if (!$zones): ?>
            <p class="eq-empty">
                Equipment is placed in a zone, and there are no zones yet.
                <a href="/portal/facility-zones/create">Add a facility zone</a> first.
            </p>
        <?php else: ?>
            <form class="eq-toolbar" method="get" action="/portal/equipment" role="search">
                <input class="eq-input eq-search" type="search" name="search" value="<?= htmlspecialchars($filters['search']) ?>"
                       placeholder="Search by name or brand" aria-label="Search equipment">
                <select class="eq-input eq-filter" name="zone" aria-label="Filter by zone" onchange="this.form.submit()">
                    <option value="">All zones</option>
                    <?php foreach ($zones as $zone): ?>
                        <option value="<?= (int) $zone['id'] ?>" <?= $filters['zone_id'] === (int) $zone['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($zone['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select class="eq-input eq-filter" name="category" aria-label="Filter by category" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $filters['category'] === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <select class="eq-input eq-filter" name="status" aria-label="Filter by status" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $filters['status'] === $key ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="eq-btn" type="submit">Search</button>
                <?php if ($isFiltered): ?>
                    <a class="eq-clear" href="/portal/equipment">Clear</a>
                <?php endif; ?>
            </form>

            <?php if (empty($items)): ?>
                <p class="eq-empty">
                    <?= $isFiltered ? 'No equipment matches your search.' : 'No equipment yet. Add the first machine or piece of gear.' ?>
                </p>
            <?php else: ?>
                <div class="eq-table-wrap">
                    <table class="eq-table">
                        <thead>
                            <tr>
                                <th scope="col">Item</th>
                                <th scope="col">Zone</th>
                                <th scope="col">Last serviced</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="eq-actions-col"><span class="eq-visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <?php
                                $sub = $categories[$item['category']] ?? '';
                                if (!empty($item['brand'])) $sub .= ' · ' . $item['brand'];
                                ?>
                                <tr>
                                    <td>
                                        <p class="eq-name"><?= htmlspecialchars($item['name']) ?></p>
                                        <p class="eq-sub"><?= htmlspecialchars($sub) ?></p>
                                        <?php if (!empty($item['notes']) && $item['status'] !== 'working'): ?>
                                            <p class="eq-sub"><?= htmlspecialchars($item['notes']) ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($item['zone_name']) ?></td>
                                    <td class="eq-nowrap">
                                        <?php $serviced = $formatDate($item['last_service_date']); ?>
                                        <a class="eq-link<?= $serviced ? '' : ' eq-status--muted' ?>" href="/portal/maintenance?equipment=<?= (int) $item['id'] ?>"
                                           title="Service history"><?= $serviced ? htmlspecialchars($serviced) : 'Not yet' ?></a>
                                    </td>
                                    <td>
                                        <span class="eq-status eq-status--<?= $statusTone[$item['status']] ?? 'muted' ?>">
                                            <?= htmlspecialchars($statuses[$item['status']] ?? $item['status']) ?>
                                        </span>
                                    </td>
                                    <td class="eq-actions-col">
                                        <div class="eq-actions">
                                            <a class="eq-btn eq-btn--sm" href="/portal/equipment/edit?id=<?= (int) $item['id'] ?>"
                                               aria-label="Edit <?= htmlspecialchars($item['name']) ?>">Edit</a>
                                            <form method="post" action="/portal/equipment/delete" class="eq-delete-form"
                                                  data-item-name="<?= htmlspecialchars($item['name']) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                                <button type="submit" class="eq-btn eq-btn--sm eq-btn--danger-text"
                                                        aria-label="Delete <?= htmlspecialchars($item['name']) ?>">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="eq-footer">
                    Showing <?= count($items) ?> of <?= $summary['total'] ?> item<?= $summary['total'] === 1 ? '' : 's' ?>
                    across <?= $summary['zones'] ?> zone<?= $summary['zones'] === 1 ? '' : 's' ?>
                </p>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<dialog class="eq-dialog" id="eq-delete-dialog" aria-labelledby="eq-delete-title">
    <h2 class="eq-dialog__title" id="eq-delete-title">Delete equipment?</h2>
    <p class="eq-dialog__text">
        <strong id="eq-delete-name">This item</strong> will be removed for good.
        If it's only broken, edit it and mark it as out of order instead.
    </p>
    <div class="eq-dialog__actions">
        <button type="button" class="eq-btn" id="eq-delete-cancel">Cancel</button>
        <button type="button" class="eq-btn eq-btn--danger" id="eq-delete-confirm">Delete item</button>
    </div>
</dialog>

<script src="/assets/js/equipment-delete.js"></script>
