<?php
// Reuses the staff list/form kit built for the equipment screens
$pageStyles = ['staff/equipment_module/_equipment'];
/*
 * Exercise library.
 * $exercises        rows from exercises, with plan_count
 * $summary          ['active', 'removed', 'muscle_groups', 'in_use']
 * $filters          ['search', 'muscle_group', 'equipment', 'view' => 'active'|'removed']
 * $muscleOptions    list of muscle groups
 * $equipmentOptions list of equipment
 * $flash            ['type' => 'success|error', 'message' => ...] or null
 */
$isRemoved = $filters['view'] === 'removed';
$isFiltered = $filters['search'] !== '' || $filters['muscle_group'] !== '' || $filters['equipment'] !== '';
$total = $isRemoved ? $summary['removed'] : $summary['active'];
$plans = fn(int $n) => $n . ' plan' . ($n === 1 ? '' : 's');
?>

<div class="eq-page">
    <?php if (!empty($flash)): ?>
        <div class="eq-flash eq-flash--<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="eq-head">
        <div>
            <h1 class="eq-title">Exercise Library</h1>
            <p class="eq-subtitle">The exercises every instructor picks from when building a workout plan.</p>
        </div>
        <a class="eq-btn eq-btn--primary" href="/portal/exercises/create">Add exercise</a>
    </div>

    <section class="eq-stats" aria-label="Library summary">
        <div class="eq-stat">
            <p class="eq-stat__label">In the library</p>
            <p class="eq-stat__value"><?= $summary['active'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Muscle groups covered</p>
            <p class="eq-stat__value"><?= $summary['muscle_groups'] ?> <span class="eq-stat__unit">of <?= count($muscleOptions) ?></span></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Used in current plans</p>
            <p class="eq-stat__value"><?= $summary['in_use'] ?></p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Removed</p>
            <p class="eq-stat__value"><?= $summary['removed'] ?></p>
        </div>
    </section>

    <section class="eq-panel">
        <form class="eq-toolbar" method="get" action="/portal/exercises" role="search">
            <?php if ($isRemoved): ?>
                <input type="hidden" name="view" value="removed">
            <?php endif; ?>
            <a class="eq-btn<?= $isRemoved ? '' : ' eq-btn--primary' ?>" href="/portal/exercises"<?= $isRemoved ? '' : ' aria-current="page"' ?>>In library (<?= $summary['active'] ?>)</a>
            <a class="eq-btn<?= $isRemoved ? ' eq-btn--primary' : '' ?>" href="/portal/exercises?view=removed"<?= $isRemoved ? ' aria-current="page"' : '' ?>>Removed (<?= $summary['removed'] ?>)</a>
            <input class="eq-input eq-search" type="search" name="search" value="<?= htmlspecialchars($filters['search']) ?>"
                   placeholder="Search exercises" aria-label="Search exercises">
            <select class="eq-input eq-filter" name="muscle" aria-label="Filter by muscle group" onchange="this.form.submit()">
                <option value="">All muscle groups</option>
                <?php foreach ($muscleOptions as $muscle): ?>
                    <option value="<?= htmlspecialchars($muscle) ?>" <?= $filters['muscle_group'] === $muscle ? 'selected' : '' ?>><?= htmlspecialchars($muscle) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="eq-input eq-filter" name="equipment" aria-label="Filter by equipment" onchange="this.form.submit()">
                <option value="">All equipment</option>
                <?php foreach ($equipmentOptions as $equipment): ?>
                    <option value="<?= htmlspecialchars($equipment) ?>" <?= $filters['equipment'] === $equipment ? 'selected' : '' ?>><?= htmlspecialchars($equipment) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="eq-btn" type="submit">Search</button>
            <?php if ($isFiltered): ?>
                <a class="eq-clear" href="/portal/exercises<?= $isRemoved ? '?view=removed' : '' ?>">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (empty($exercises)): ?>
            <p class="eq-empty">
                <?php if ($isFiltered): ?>
                    No exercises match your search.
                <?php elseif ($isRemoved): ?>
                    Nothing has been removed. Exercises you remove from the library show up here so you can bring them back.
                <?php else: ?>
                    The library is empty. <a href="/portal/exercises/create">Add the first exercise</a>.
                <?php endif; ?>
            </p>
        <?php else: ?>
            <div class="eq-table-wrap">
                <table class="eq-table">
                    <thead>
                        <tr>
                            <th scope="col">Exercise</th>
                            <th scope="col">Muscle group</th>
                            <th scope="col">Equipment</th>
                            <th scope="col">Used in</th>
                            <th scope="col" class="eq-actions-col"><span class="eq-visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($exercises as $x): ?>
                            <?php $count = (int) $x['plan_count']; ?>
                            <tr>
                                <td><p class="eq-name"><?= htmlspecialchars($x['name']) ?></p></td>
                                <td><?= htmlspecialchars($x['muscle_group']) ?></td>
                                <td><?= htmlspecialchars($x['equipment']) ?></td>
                                <td class="eq-nowrap">
                                    <?= $count > 0 ? $plans($count) : '<span class="eq-status--muted">Not used</span>' ?>
                                </td>
                                <td class="eq-actions-col">
                                    <div class="eq-actions">
                                        <?php if ($isRemoved): ?>
                                            <form method="post" action="/portal/exercises/restore" class="eq-delete-form">
                                                <input type="hidden" name="id" value="<?= (int) $x['id'] ?>">
                                                <button type="submit" class="eq-btn eq-btn--sm"
                                                        aria-label="Restore <?= htmlspecialchars($x['name']) ?>">Restore</button>
                                            </form>
                                        <?php else: ?>
                                            <a class="eq-btn eq-btn--sm" href="/portal/exercises/edit?id=<?= (int) $x['id'] ?>"
                                               aria-label="Edit <?= htmlspecialchars($x['name']) ?>">Edit</a>
                                            <form method="post" action="/portal/exercises/remove" class="eq-delete-form xl-remove-form"
                                                  data-name="<?= htmlspecialchars($x['name']) ?>" data-plans="<?= $count ?>">
                                                <input type="hidden" name="id" value="<?= (int) $x['id'] ?>">
                                                <button type="submit" class="eq-btn eq-btn--sm eq-btn--danger-text"
                                                        aria-label="Remove <?= htmlspecialchars($x['name']) ?>">Remove</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="eq-footer">Showing <?= count($exercises) ?> of <?= $total ?> exercise<?= $total === 1 ? '' : 's' ?></p>
        <?php endif; ?>
    </section>
</div>

<dialog class="eq-dialog" id="xl-remove-dialog" aria-labelledby="xl-remove-title">
    <h2 class="eq-dialog__title" id="xl-remove-title">Remove from the library?</h2>
    <p class="eq-dialog__text">
        <strong id="xl-remove-name">This exercise</strong> won't be offered for new plans.
        <span id="xl-remove-plans"></span>
        You can bring it back from Removed at any time.
    </p>
    <div class="eq-dialog__actions">
        <button type="button" class="eq-btn" id="xl-remove-cancel">Cancel</button>
        <button type="button" class="eq-btn eq-btn--danger" id="xl-remove-confirm">Remove exercise</button>
    </div>
</dialog>

<script src="/assets/js/exercise-library.js"></script>
