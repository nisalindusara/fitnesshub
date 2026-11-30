<?php
$pageStyles = ['staff/equipment_module/_equipment'];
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

    <section class="eq-stats" aria-label="Zone summary">
        <div class="eq-stat">
            <p class="eq-stat__label">Zones</p>
            <p class="eq-stat__value"><?= $summary['total'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Open</p>
            <p class="eq-stat__value"><?= $summary['open'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Closed</p>
            <p class="eq-stat__value"><?= $summary['closed'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Capacity of open zones</p>
            <p class="eq-stat__value"><?= $summary['open_capacity'] ?> <span class="eq-stat__unit">people</span></p>
        </div>
    </section>

    <section class="eq-panel">
        <form class="eq-toolbar" method="get" action="/portal/facility-zones" role="search">
            <input class="eq-input eq-search" type="search" name="search" value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by zone or location" aria-label="Search zones">
            <select class="eq-input eq-filter" name="status" aria-label="Filter by status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>Open</option>
                <option value="closed" <?= $statusFilter === 'closed' ? 'selected' : '' ?>>Closed</option>
            </select>
            <button class="eq-btn" type="submit">Search</button>
            <?php if ($isFiltered): ?>
                <a class="eq-clear" href="/portal/facility-zones">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (empty($zones)): ?>
            <p class="eq-empty">
                <?= $isFiltered ? 'No zones match your search.' : 'No zones yet. Add the first area of the gym to get started.' ?>
            </p>
        <?php else: ?>
            <div class="eq-table-wrap">
                <table class="eq-table">
                    <thead>
                        <tr>
                            <th scope="col">Zone</th>
                            <th scope="col">Location</th>
                            <th scope="col" class="eq-num">Capacity</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="eq-actions-col"><span class="eq-visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($zones as $zone): ?>
                            <tr>
                                <td>
                                    <p class="eq-name"><?= htmlspecialchars($zone['name']) ?></p>
                                    <?php if (!empty($zone['description'])): ?>
                                        <p class="eq-sub"><?= htmlspecialchars($zone['description']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($zone['location']) ?></td>
                                <td class="eq-num"><?= (int) $zone['capacity'] ?></td>
                                <td>
                                    <span class="eq-status eq-status--<?= $zone['status'] === 'open' ? 'good' : 'muted' ?>">
                                        <?= $zone['status'] === 'open' ? 'Open' : 'Closed' ?>
                                    </span>
                                </td>
                                <td class="eq-actions-col">
                                    <div class="eq-actions">
                                        <a class="eq-btn eq-btn--sm" href="/portal/facility-zones/edit?id=<?= (int) $zone['id'] ?>"
                                           aria-label="Edit <?= htmlspecialchars($zone['name']) ?>">Edit</a>
                                        <form method="post" action="/portal/facility-zones/delete" class="eq-delete-form"
                                              data-item-name="<?= htmlspecialchars($zone['name']) ?>">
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
            <p class="eq-footer">Showing <?= count($zones) ?> of <?= $summary['total'] ?> zone<?= $summary['total'] === 1 ? '' : 's' ?></p>
        <?php endif; ?>
    </section>
</div>

<dialog class="eq-dialog" id="eq-delete-dialog" aria-labelledby="eq-delete-title">
    <h2 class="eq-dialog__title" id="eq-delete-title">Delete zone?</h2>
    <p class="eq-dialog__text">
        <strong id="eq-delete-name">This zone</strong> will be removed for good.
        If it's only closed for a while, edit it and mark it as closed instead.
    </p>
    <div class="eq-dialog__actions">
        <button type="button" class="eq-btn" id="eq-delete-cancel">Cancel</button>
        <button type="button" class="eq-btn eq-btn--danger" id="eq-delete-confirm">Delete zone</button>
    </div>
</dialog>

<script src="/assets/js/equipment-delete.js"></script>
