<?php
$pageStyles = ['staff/analytics_module/at_risk_members'];

$asOfDate = $asOfDate ?? date('Y-m-d');
$members = $members ?? null;
$reportError = $reportError ?? null;

$escape = static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$count = static fn($value): string =>
    number_format((int) ($value ?? 0));

$formatDate = static function ($value): string {
    if (empty($value)) {
        return 'No visit on record';
    }

    try {
        return (new DateTimeImmutable((string) $value))->format('d M Y');
    } catch (Throwable $e) {
        return '—';
    }
};

$membershipLabel = static function (array $member) use ($formatDate): string {
    $status = $member['membership_status'] ?? null;
    $endDate = $member['membership_end_date'] ?? null;

    if (!$status) {
        return 'No membership record';
    }

    $label = ucfirst(strtolower((string) $status));

    if ($endDate) {
        $label .= ' · ends ' . $formatDate($endDate);
    }

    return $label;
};

$highCount = 0;
$mediumCount = 0;

if (is_array($members)) {
    foreach ($members as $member) {
        if (($member['risk_level'] ?? '') === 'high') {
            $highCount++;
        } elseif (($member['risk_level'] ?? '') === 'medium') {
            $mediumCount++;
        }
    }
}
?>

<div class="risk-page">
    <header class="risk-header">
        <div>
            <h1 class="risk-title">At-Risk Members</h1>
            <p class="risk-subtitle">
                Members with attendance or membership warning signs.
            </p>
        </div>
        <a class="risk-back-link" href="/portal/reports">All reports</a>
    </header>

    <form class="risk-filter" method="get" action="/portal/reports/at-risk">
        <div class="risk-filter__field">
            <label for="risk-as-of">Evaluate as of</label>
            <input
                id="risk-as-of"
                name="as_of"
                type="date"
                value="<?= $escape($asOfDate) ?>"
                required
            >
        </div>

        <button class="risk-filter__submit" type="submit">
            Update report
        </button>
    </form>

    <?php if ($reportError !== null): ?>
        <div class="risk-alert" role="alert">
            <strong>Could not load this report.</strong>
            <span><?= $escape($reportError) ?></span>
        </div>
    <?php elseif (is_array($members)): ?>
        <section class="risk-summary" aria-label="At-risk member summary">
            <article class="risk-summary__card risk-summary__card--high">
                <p class="risk-summary__label">High risk</p>
                <p class="risk-summary__value"><?= $count($highCount) ?></p>
            </article>

            <article class="risk-summary__card risk-summary__card--medium">
                <p class="risk-summary__label">Medium risk</p>
                <p class="risk-summary__value"><?= $count($mediumCount) ?></p>
            </article>

            <article class="risk-summary__card">
                <p class="risk-summary__label">Total flagged</p>
                <p class="risk-summary__value"><?= $count(count($members)) ?></p>
            </article>
        </section>

        <section class="risk-panel" aria-labelledby="risk-table-title">
            <div class="risk-panel__header">
                <h2 id="risk-table-title">Members to review</h2>
                <p>Evaluated as of <?= $escape($formatDate($asOfDate)) ?></p>
            </div>

            <?php if (!$members): ?>
                <p class="risk-empty">
                    No members match the current warning rules for this date.
                </p>
            <?php else: ?>
                <div class="risk-table-wrap">
                    <table class="risk-table">
                        <thead>
                            <tr>
                                <th scope="col">Member</th>
                                <th scope="col">Why flagged</th>
                                <th scope="col">Visits</th>
                                <th scope="col">Last visit</th>
                                <th scope="col">Membership</th>
                                <th scope="col">Risk</th>
                                <th scope="col"><span class="risk-visually-hidden">Details</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $member): ?>
                                <?php
                                $risk = in_array(
                                    $member['risk_level'] ?? '',
                                    ['high', 'medium', 'low'],
                                    true
                                ) ? $member['risk_level'] : 'medium';

                                $memberId = (int) ($member['member_id'] ?? 0);
                                $flags = $member['flags'] ?? [];
                                ?>
                                <tr>
                                    <td>
                                        <span class="risk-member-name">
                                            <?= $escape($member['name'] ?? 'Unknown member') ?>
                                        </span>
                                        <span class="risk-member-email">
                                            <?= $escape($member['email'] ?? '') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($flags): ?>
                                            <ul class="risk-flags">
                                                <?php foreach ($flags as $flag): ?>
                                                    <li><?= $escape($flag) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= $count($member['recent_visits'] ?? 0) ?>
                                        recent /
                                        <?= $count($member['previous_visits'] ?? 0) ?>
                                        previous
                                    </td>
                                    <td>
                                        <?= $escape($formatDate($member['last_visit_at'] ?? null)) ?>
                                        <?php if (isset($member['days_since_last_visit'])): ?>
                                            <span class="risk-cell-note">
                                                <?= $count($member['days_since_last_visit']) ?> days ago
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $escape($membershipLabel($member)) ?></td>
                                    <td>
                                        <span class="risk-badge risk-badge--<?= $escape($risk) ?>">
                                            <?= $escape(ucfirst($risk)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($memberId > 0): ?>
                                            <a
                                                class="risk-details-link"
                                                href="/portal/reports/member-performance?id=<?= rawurlencode((string) $memberId) ?>"
                                            >View</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>