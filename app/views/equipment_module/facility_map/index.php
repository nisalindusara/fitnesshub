<?php
$pageStyles = ['staff/equipment_module/_equipment', 'staff/equipment_module/facility_map/index'];
/*
 * Facility map: one card per zone with its equipment status.
 * $zones     rows from FacilityZoneService::map(): id, name, location, capacity, description,
 *            is_open, total, working, needs_service, out_of_order
 * $summary   people_now, zones, zones_open, open_capacity, equipment, needs_service, out_of_order
 * $canManage true if the viewer can open the Equipment and Facility Zones pages
 *            (each card then links to the zone's equipment, or to adding some if it has none)
 */
$plural = fn(int $n, string $one, string $many) => $n . ' ' . ($n === 1 ? $one : $many);
?>

<div class="eq-page">
    <div class="eq-head">
        <div>
            <h1 class="eq-title">Facility Map</h1>
            <p class="eq-subtitle">Every zone of the gym, whether it's open, and the state of its equipment.</p>
        </div>
        <?php if ($canManage): ?>
            <div class="fm-head-actions">
                <a class="eq-btn" href="/portal/facility-zones">Facility zones</a>
                <a class="eq-btn" href="/portal/equipment">Equipment</a>
            </div>
        <?php endif; ?>
    </div>

    <section class="eq-stats" aria-label="Gym right now">
        <div class="eq-stat">
            <p class="eq-stat__label">People in the gym now</p>
            <p class="eq-stat__value"><?= $summary['people_now'] ?></p>
            <p class="fm-stat__meta">Checked in today and not checked out yet</p>
        </div>
        <div class="eq-stat">
            <p class="eq-stat__label">Zones open</p>
            <p class="eq-stat__value"><?= $summary['zones_open'] ?> <span class="eq-stat__unit">of <?= $summary['zones'] ?></span></p>
            <p class="fm-stat__meta">Room for <?= $plural($summary['open_capacity'], 'person', 'people') ?> in open zones</p>
        </div>
        <div class="eq-stat<?= $summary['out_of_order'] > 0 ? ' eq-stat--alert' : '' ?>">
            <p class="eq-stat__label">Out of order</p>
            <p class="eq-stat__value"><?= $summary['out_of_order'] ?> <span class="eq-stat__unit">of <?= $plural($summary['equipment'], 'item', 'items') ?></span></p>
            <p class="fm-stat__meta">
                <?php if ($summary['needs_service'] === 0): ?>
                    Nothing else needs a service
                <?php else: ?>
                    <?= $summary['needs_service'] === 1 ? '1 other item needs' : $summary['needs_service'] . ' other items need' ?> a service
                <?php endif; ?>
            </p>
        </div>
    </section>

    <?php if (empty($zones)): ?>
        <section class="eq-panel">
            <p class="fm-empty">
                No zones yet.
                <?php if ($canManage): ?>
                    <a href="/portal/facility-zones/create">Add the first area of the gym</a> to see it here.
                <?php endif; ?>
            </p>
        </section>
    <?php else: ?>
        <ul class="fm-grid" aria-label="Zones">
            <?php foreach ($zones as $zone):
                $classes = 'fm-zone'
                    . ($zone['out_of_order'] > 0 ? ' fm-zone--alert' : '')
                    . ($zone['is_open'] ? '' : ' fm-zone--closed');
                $tag = $canManage ? 'a' : 'div';
                // An empty zone goes to the add form with the zone already picked
                $url = $zone['total'] === 0 ? '/portal/equipment/create?zone=' : '/portal/equipment?zone=';
                $href = $canManage ? ' href="' . $url . (int) $zone['id'] . '"' : '';
            ?>
                <li>
                    <<?= $tag ?> class="<?= $classes ?>"<?= $href ?>>
                        <div class="fm-zone__top">
                            <h2 class="fm-zone__name"><?= htmlspecialchars($zone['name']) ?></h2>
                            <span class="fm-zone__state fm-zone__state--<?= $zone['is_open'] ? 'open' : 'closed' ?>">
                                <?= $zone['is_open'] ? 'Open' : 'Closed' ?>
                            </span>
                        </div>
                        <p class="fm-zone__meta">
                            <?= htmlspecialchars($zone['location']) ?>
                            <?php if ($zone['capacity'] > 0): ?>
                                <span aria-hidden="true">·</span> Up to <?= $plural($zone['capacity'], 'person', 'people') ?>
                            <?php endif; ?>
                        </p>

                        <?php if ($zone['total'] === 0): ?>
                            <p class="fm-zone__none">No equipment in this zone yet</p>
                        <?php else: ?>
                            <dl class="fm-counts">
                                <div class="fm-count<?= $zone['working'] > 0 ? ' fm-count--good' : '' ?>">
                                    <dt>Working</dt>
                                    <dd><?= $zone['working'] ?></dd>
                                </div>
                                <div class="fm-count<?= $zone['needs_service'] > 0 ? ' fm-count--warn' : '' ?>">
                                    <dt>Needs service</dt>
                                    <dd><?= $zone['needs_service'] ?></dd>
                                </div>
                                <div class="fm-count<?= $zone['out_of_order'] > 0 ? ' fm-count--bad' : '' ?>">
                                    <dt>Out of order</dt>
                                    <dd><?= $zone['out_of_order'] ?></dd>
                                </div>
                            </dl>
                        <?php endif; ?>

                        <?php if ($canManage): ?>
                            <span class="fm-zone__link">
                                <?= $zone['total'] === 0 ? 'Add equipment' : 'View ' . $plural($zone['total'], 'item', 'items') ?>
                            </span>
                        <?php endif; ?>
                    </<?= $tag ?>>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
