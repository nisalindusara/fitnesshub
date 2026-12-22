<?php
$pageStyles = ['staff/equipment_module/_equipment', 'staff/equipment_module/facility_zones/index'];
/*
 * Facility zones list.
 * $zones        rows from facility_zones
 * $summary      ['total', 'open', 'closed', 'open_capacity']
 * $search       string
 * $statusFilter '' | 'open' | 'closed'
 * $flash        ['type' => 'success|error', 'message' => ...] or null
 */
$isFiltered = $search !== '' || $statusFilter !== '';
?>

<div class="eq-page">
    <?php if (!empty($flash)): ?>
        <div class="eq-flash eq-flash--<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="eq-head">
        <div>
            <h1 class="eq-title">Facility Zones</h1>
            <p class="eq-subtitle">The areas of the gym, such as the cardio zone or a studio. Equipment is placed in a zone.</p>
        </div>
        <a class="eq-btn eq-btn--primary" href="/portal/facility-zones/create">Add zone</a>
    </div>

    <section class="fz-stats" aria-label="Zone summary">
        <div class="fz-stat">
            <p class="fz-stat__label">Zones</p>
            <p class="fz-stat__value"><?= $summary['total'] ?></p>
        </div>
        <div class="fz-stat">
            <p class="fz-stat__label">Open</p>
            <p class="fz-stat__value"><?= $summary['open'] ?></p>
        </div>
        <div class="fz-stat">
            <p class="fz-stat__label">Closed</p>
            <p class="fz-stat__value"><?= $summary['closed'] ?></p>
        </div>
        <div class="fz-stat">
            <p class="fz-stat__label">Capacity of open zones</p>
            <p class="fz-stat__value"><?= $summary['open_capacity'] ?> <span class="fz-stat__unit">people</span></p>
        </div>
    </section>

    <section class="eq-panel">
        <form class="fz-toolbar" method="get" action="/portal/facility-zones" role="search">
            <input class="eq-input fz-search" type="search" name="search" value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by zone or location" aria-label="Search zones">
            <select class="eq-input fz-filter" name="status" aria-label="Filter by status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>Open</option>
                <option value="closed" <?= $statusFilter === 'closed' ? 'selected' : '' ?>>Closed</option>
            </select>
            <button class="eq-btn" type="submit">Search</button>
            <?php if ($isFiltered): ?>
                <a class="fz-clear" href="/portal/facility-zones">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (empty($zones)): ?>
            <p class="fz-empty">
                <?= $isFiltered ? 'No zones match your search.' : 'No zones yet. Add the first area of the gym to get started.' ?>
            </p>
        <?php else: ?>
            <div class="fz-table-wrap">
                <table class="fz-table">
                    <thead>
                        <tr>
                            <th scope="col">Zone</th>
                            <th scope="col">Location</th>
                            <th scope="col" class="fz-num">Capacity</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="fz-actions-col"><span class="eq-visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($zones as $zone): ?>
                            <tr>
                                <td>
                                    <p class="fz-name"><?= htmlspecialchars($zone['name']) ?></p>
                                    <?php if (!empty($zone['description'])): ?>
                                        <p class="fz-desc"><?= htmlspecialchars($zone['description']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($zone['location']) ?></td>
                                <td class="fz-num"><?= (int) $zone['capacity'] ?></td>
                                <td>
                                    <span class="fz-status fz-status--<?= $zone['status'] === 'open' ? 'open' : 'closed' ?>">
                                        <?= $zone['status'] === 'open' ? 'Open' : 'Closed' ?>
                                    </span>
                                </td>
                                <td class="fz-actions-col">
                                    <div class="fz-actions">
                                        <a class="eq-btn eq-btn--sm" href="/portal/facility-zones/edit?id=<?= (int) $zone['id'] ?>"
                                           aria-label="Edit <?= htmlspecialchars($zone['name']) ?>">Edit</a>
                                        <form method="post" action="/portal/facility-zones/delete" class="fz-delete-form"
                                              data-zone-name="<?= htmlspecialchars($zone['name']) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $zone['id'] ?>">
                                            <button type="submit" class="eq-btn eq-btn--sm eq-btn--danger-text"
                                                    aria-label="Delete <?= htmlspecialchars($zone['name']) ?>">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="fz-footer">Showing <?= count($zones) ?> of <?= $summary['total'] ?> zone<?= $summary['total'] === 1 ? '' : 's' ?></p>
        <?php endif; ?>
    </section>
</div>

<dialog class="fz-dialog" id="fz-delete-dialog" aria-labelledby="fz-delete-title">
    <h2 class="fz-dialog__title" id="fz-delete-title">Delete zone?</h2>
    <p class="fz-dialog__text">
        <strong id="fz-delete-name">This zone</strong> will be removed for good.
        If it's only closed for a while, edit it and mark it as closed instead.
    </p>
    <div class="fz-dialog__actions">
        <button type="button" class="eq-btn" id="fz-delete-cancel">Cancel</button>
        <button type="button" class="eq-btn eq-btn--danger" id="fz-delete-confirm">Delete zone</button>
    </div>
</dialog>

<script src="/assets/js/facility-zones.js"></script>
