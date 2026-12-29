<?php
$pageStyles = ['staff/analytics_module/reports'];

$fromDate = $fromDate ?? date('Y-m-01');
$toDate = $toDate ?? date('Y-m-d');
$overview = $overview ?? null;
$reportError = $reportError ?? null;

$revenue = $overview['revenue'] ?? [];
$memberships = $overview['memberships'] ?? [];
$attendance = $overview['attendance'] ?? [];
$classOccupancy = $overview['classOccupancy'] ?? [];
$memberOptions = $memberOptions ?? [];

$money = static fn($amount): string =>
    'LKR ' . number_format((float) ($amount ?? 0), 2);

$count = static fn($value): string =>
    number_format((int) ($value ?? 0));

$escape = static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<div class="reports-page">
    <header class="reports-header">
        <div>
            <h1 class="reports-title">Reports</h1>
            <p class="reports-subtitle">
                Review membership, revenue, attendance, and class occupancy for a date range.
            </p>
        </div>
    </header>

    <form class="reports-filter" method="get" action="/portal/reports">
        <div class="reports-filter__field">
            <label for="report-from">From</label>
            <input
                id="report-from"
                name="from"
                type="date"
                value="<?= $escape($fromDate) ?>"
                aria-describedby="report-date-help"
            >
        </div>

        <div class="reports-filter__field">
            <label for="report-to">To</label>
            <input
                id="report-to"
                name="to"
                type="date"
                value="<?= $escape($toDate) ?>"
                aria-describedby="report-date-help"
            >
        </div>

        <button class="reports-filter__submit" type="submit">Update report</button>
        <p class="reports-filter__help" id="report-date-help">
            Enter dates in YYYY-MM-DD format.
        </p>
    </form>

    <?php if ($reportError !== null): ?>
        <div class="reports-alert" role="alert">
            <strong>Could not load this report.</strong>
            <span><?= $escape($reportError) ?></span>
            <span>Your selected dates are still in the fields above.</span>
        </div>
    <?php elseif ($overview !== null): ?>
        <section class="reports-cards" aria-label="Report summary">
            <article class="reports-card">
                <p class="reports-card__label">Verified revenue</p>
                <p class="reports-card__value"><?= $money($revenue['total_revenue'] ?? 0) ?></p>
                <p class="reports-card__meta">
                    <?= $count($revenue['payment_count'] ?? 0) ?> verified payments
                </p>
            </article>

            <article class="reports-card">
                <p class="reports-card__label">Active members</p>
                <p class="reports-card__value"><?= $count($memberships['active_member_count'] ?? 0) ?></p>
                <p class="reports-card__meta">
                    <?= $count($memberships['expiring_within_7_days'] ?? 0) ?>
                    memberships ending within 7 days
                </p>
            </article>

            <article class="reports-card">
                <p class="reports-card__label">Member check-ins</p>
                <p class="reports-card__value"><?= $count($attendance['check_in_count'] ?? 0) ?></p>
                <p class="reports-card__meta">
                    <?= $count($attendance['unique_members'] ?? 0) ?> unique members
                </p>
            </article>

            <article class="reports-card">
                <p class="reports-card__label">Class occupancy</p>
                <p class="reports-card__value">
                    <?= number_format((float) ($classOccupancy['fill_rate_percent'] ?? 0), 1) ?>%
                </p>
                <p class="reports-card__meta">
                    <?= $count($classOccupancy['confirmed_bookings'] ?? 0) ?>
                    bookings of <?= $count($classOccupancy['total_seats'] ?? 0) ?> seats
                </p>
            </article>

            <article class="reports-card reports-card--alert">
                <p class="reports-card__label">Flagged members</p>
                <p class="reports-card__value"><?= $count($overview['atRiskMembers'] ?? 0) ?></p>
                <p class="reports-card__meta">Based on attendance and membership signals</p>
            </article>
        </section>

        <section class="reports-links" aria-labelledby="reports-links-title">
            <h2 id="reports-links-title">Detailed reports</h2>

            <h2><a href="/portal/reports/at-risk">View flagged members</a></h2>

            <form
                class="reports-member-select"
                method="get"
                action="/portal/reports/member-performance"
            >
                <h2 id="performance-member-id">Member performance</h2>

                <select
                    id="performance-member-id"
                    name="id"
                    required
                    <?= empty($memberOptions) ? 'disabled' : '' ?>
                >
                    <option value="">Select a member</option>

                    <?php foreach ($memberOptions as $memberOption): ?>
                        <?php
                        $memberName = trim(
                            $memberOption['first_name'] . ' ' .
                            $memberOption['last_name']
                        );
                        ?>
                        <option value="<?= (int) $memberOption['member_id'] ?>">
                            <?= $escape($memberName) ?>
                            <?php if (!empty($memberOption['member_code'])): ?>
                                · <?= $escape($memberOption['member_code']) ?>
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button
                    class="reports-filter__submit"
                    type="submit"
                    <?= empty($memberOptions) ? 'disabled' : '' ?>
                >
                    Open performance
                </button>
            </form>

            <?php if (empty($memberOptions)): ?>
                <p>No active member accounts are available.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>