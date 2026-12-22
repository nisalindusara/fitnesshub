<?php
$pageStyles[] = 'staff/staff/dashboard/_manager-summary';

$overview = $data['overview'] ?? [];
$revenue = $overview['revenue'] ?? [];
$memberships = $overview['memberships'] ?? [];
$attendance = $overview['attendance'] ?? [];
$classOccupancy = $overview['classOccupancy'] ?? [];
$atRiskMembers = $data['atRiskMembers'] ?? [];
$instructors = $data['instructors'] ?? [];
$heatmapRows = $data['attendanceHeatmap'] ?? [];

$highRiskCount = count(array_filter(
    $atRiskMembers,
    fn(array $member): bool => ($member['risk_level'] ?? '') === 'high'
));
$mediumRiskCount = count($atRiskMembers) - $highRiskCount;

$hours = [5, 7, 9, 11, 13, 15, 17, 19, 21];
$days = [
    2 => 'Mon',
    3 => 'Tue',
    4 => 'Wed',
    5 => 'Thu',
    6 => 'Fri',
    7 => 'Sat',
    1 => 'Sun',
];

$heatmap = [];
foreach (array_keys($days) as $weekday) {
    $heatmap[$weekday] = array_fill_keys($hours, 0);
}

foreach ($heatmapRows as $row) {
    $weekday = (int) ($row['weekday_number'] ?? 0);
    $hour = (int) ($row['hour_of_day'] ?? -1);
    $count = (int) ($row['check_in_count'] ?? 0);

    // The current heatmap displays two-hour slots from 5 AM to 10 PM.
    if (!isset($heatmap[$weekday]) || $hour < 5 || $hour > 22) {
        continue;
    }

    $slot = 5 + (2 * intdiv($hour - 5, 2));
    $slot = min(21, $slot);
    $heatmap[$weekday][$slot] += $count;
}

$maxVisits = 0;
foreach ($heatmap as $dayValues) {
    $maxVisits = max($maxVisits, ...array_values($dayValues));
}

$heatLevel = static function (int $count) use ($maxVisits): int {
    if ($count === 0 || $maxVisits === 0) {
        return 0;
    }

    return min(4, max(1, (int) ceil(($count / $maxVisits) * 4)));
};

$money = static fn($amount): string =>
    'LKR ' . number_format((float) ($amount ?? 0), 2);

$fromDate = $data['fromDate'] ?? date('Y-m-01');
$toDate = $data['toDate'] ?? date('Y-m-d');
?>

<?php if (!empty($reportError)): ?>
    <div class="mgr-alert" role="alert">
        <strong>Could not load the manager report.</strong>
        <span><?= htmlspecialchars($reportError) ?></span>
    </div>
<?php else: ?>

<form class="mgr-toolbar mgr-filter-form" method="get" action="/portal">
    <input type="hidden" name="section" value="manager-summary">

    <div class="mgr-period">
        <label class="mgr-period-label" for="manager-from">From</label>
        <input
            class="mgr-date-input"
            id="manager-from"
            type="date"
            name="from"
            value="<?= htmlspecialchars($fromDate) ?>"
            required
        >

        <label class="mgr-period-label" for="manager-to">To</label>
        <input
            class="mgr-date-input"
            id="manager-to"
            type="date"
            name="to"
            value="<?= htmlspecialchars($toDate) ?>"
            required
        >
    </div>

    <button class="mgr-btn" type="submit">Apply dates</button>
</form>

<section class="mgr-kpi-row" aria-label="Manager summary">
    <article class="mgr-kpi-card mgr-bg-blue">
        <div class="mgr-kpi-title">Verified Revenue</div>
        <div class="mgr-kpi-value">
            <?= htmlspecialchars($money($revenue['total_revenue'] ?? 0)) ?>
        </div>
        <div class="mgr-kpi-sub">
            <?= (int) ($revenue['payment_count'] ?? 0) ?> verified payments
        </div>
    </article>

    <article class="mgr-kpi-card mgr-bg-gray">
        <div class="mgr-kpi-title">Active Members</div>
        <div class="mgr-kpi-value">
            <?= number_format((int) ($memberships['active_member_count'] ?? 0)) ?>
        </div>
        <div class="mgr-kpi-sub">
            <?= (int) ($memberships['expiring_within_7_days'] ?? 0) ?>
            memberships ending within 7 days
        </div>
    </article>

    <article class="mgr-kpi-card mgr-bg-blue">
        <div class="mgr-kpi-title">Member Check-ins</div>
        <div class="mgr-kpi-value">
            <?= number_format((int) ($attendance['check_in_count'] ?? 0)) ?>
        </div>
        <div class="mgr-kpi-sub">
            <?= number_format((int) ($attendance['unique_members'] ?? 0)) ?>
            distinct members in this period
        </div>
    </article>

    <article class="mgr-kpi-card mgr-bg-gray">
        <div class="mgr-kpi-title">Class Occupancy</div>
        <div class="mgr-kpi-value">
            <?= number_format((float) ($classOccupancy['fill_rate_percent'] ?? 0), 1) ?>%
        </div>
        <div class="mgr-kpi-sub">
            <?= (int) ($classOccupancy['confirmed_bookings'] ?? 0) ?>
            confirmed bookings across
            <?= (int) ($classOccupancy['session_count'] ?? 0) ?> sessions
        </div>
    </article>
</section>

<div class="mgr-row">
    <section class="mgr-section mgr-wide">
        <div class="mgr-heading-row">
            <h2 class="mgr-section-title">Flagged Members</h2>
            <a class="mgr-link" href="/portal/reports/at-risk">View all</a>
        </div>

        <div class="mgr-flag-boxes">
            <div class="mgr-flag-box">
                <div class="mgr-flag-number"><?= $highRiskCount ?></div>
                <div class="mgr-flag-label">High risk</div>
            </div>
            <div class="mgr-flag-box">
                <div class="mgr-flag-number"><?= $mediumRiskCount ?></div>
                <div class="mgr-flag-label">Medium risk</div>
            </div>
        </div>

        <?php if (!$atRiskMembers): ?>
            <p class="mgr-empty">No members currently meet the attendance or membership flags.</p>
        <?php else: ?>
            <div class="mgr-list">
                <?php foreach (array_slice($atRiskMembers, 0, 6) as $member): ?>
                    <?php
                    $risk = ($member['risk_level'] ?? '') === 'high' ? 'high' : 'medium';
                    $lastVisit = $member['last_visit_at'] ?? null;
                    $lastVisitLabel = $lastVisit
                        ? date('M j, Y', strtotime($lastVisit))
                        : 'No visits recorded';
                    ?>
                    <a
                        class="mgr-list-item mgr-list-item-link"
                        href="/portal/reports/member-performance?id=<?= (int) $member['member_id'] ?>"
                    >
                        <span class="mgr-list-info">
                            <span class="mgr-list-name">
                                <?= htmlspecialchars($member['name'] ?? 'Member') ?>
                            </span>
                            <span class="mgr-list-detail">
                                <?= htmlspecialchars(implode(' · ', $member['flags'] ?? [])) ?>
                            </span>
                        </span>
                        <span class="mgr-list-side">
                            <span><?= htmlspecialchars($lastVisitLabel) ?></span>
                            <span class="mgr-risk-badge mgr-risk-badge--<?= $risk ?>">
                                <?= htmlspecialchars(ucfirst($risk)) ?>
                            </span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="mgr-section mgr-narrow">
        <div class="mgr-heading-row">
            <h2 class="mgr-section-title">When Members Visit</h2>
            <span class="mgr-heading-note">
                <?= htmlspecialchars($fromDate) ?> to <?= htmlspecialchars($toDate) ?>
            </span>
        </div>

        <div class="mgr-heat-scroll">
            <div class="mgr-heatmap">
                <div aria-hidden="true"></div>
                <?php foreach ($hours as $hour): ?>
                    <div class="mgr-heat-hour">
                        <?= $hour > 12 ? ($hour - 12) . ' PM' : $hour . ' AM' ?>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($days as $weekday => $dayLabel): ?>
                    <div class="mgr-heat-day"><?= htmlspecialchars($dayLabel) ?></div>
                    <?php foreach ($hours as $hour): ?>
                        <?php $count = $heatmap[$weekday][$hour]; ?>
                        <div
                            class="mgr-heat-cell mgr-lvl-<?= $heatLevel($count) ?>"
                            title="<?= htmlspecialchars($dayLabel . ', ' . $hour . ':00 — ' . $count . ' check-ins') ?>"
                            aria-label="<?= htmlspecialchars($dayLabel . ', ' . $hour . ':00, ' . $count . ' check-ins') ?>"
                        ></div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mgr-heat-legend" aria-hidden="true">
            <span>Quieter</span>
            <?php for ($level = 0; $level <= 4; $level++): ?>
                <span class="mgr-swatch mgr-lvl-<?= $level ?>"></span>
            <?php endfor; ?>
            <span>Busier</span>
        </div>
    </section>
</div>

<section class="mgr-section mgr-scroll-x">
    <div class="mgr-heading-row">
        <h2 class="mgr-section-title">Instructor Performance</h2>
        <span class="mgr-heading-note">
            <?= htmlspecialchars($fromDate) ?> to <?= htmlspecialchars($toDate) ?>
        </span>
    </div>

    <?php if (!$instructors): ?>
        <p class="mgr-empty">No instructor activity was found for this period.</p>
    <?php else: ?>
        <div class="mgr-report-table-wrap">
            <table class="mgr-report-table">
                <thead>
                    <tr>
                        <th>Instructor</th>
                        <th>Active clients</th>
                        <th>PT completed</th>
                        <th>PT no-show rate</th>
                        <th>Classes completed</th>
                        <th>Total delivered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($instructors as $instructor): ?>
                        <tr>
                            <th scope="row">
                                <?= htmlspecialchars(trim(
                                    ($instructor['first_name'] ?? '') . ' ' .
                                    ($instructor['last_name'] ?? '')
                                )) ?>
                            </th>
                            <td><?= (int) ($instructor['active_clients'] ?? 0) ?></td>
                            <td><?= (int) ($instructor['completed_pt_sessions'] ?? 0) ?></td>
                            <td><?= number_format((float) ($instructor['pt_no_show_rate_percent'] ?? 0), 1) ?>%</td>
                            <td><?= (int) ($instructor['completed_classes'] ?? 0) ?></td>
                            <td><?= (int) ($instructor['total_sessions_delivered'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php endif; ?>