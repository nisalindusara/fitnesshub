<?php
$pageStyles = ['staff/work_schedule_module/instructor/my_schedule'];
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$url = fn(DateTimeImmutable $day) => '/portal/schedule?week=' . $day->format('Y-m-d');
$days = [];
for ($i = 0; $i < 7; $i++) $days[] = $monday->modify("+{$i} days");
$minutes = fn($time) => (int) substr($time, 0, 2) * 60 + (int) substr($time, 3, 2);
$firstHour = 6;
$lastHour = 23;
$byDay = [];
$allDay = [];
$items = [];
foreach ($sessions as $s) {
    $start = $minutes($s['start_time']);
    $end = $minutes($s['end_time']);
    $firstHour = min($firstHour, (int) floor($start / 60));
    $lastHour = max($lastHour, (int) ceil($end / 60));
    $type = $s['session_type'];
    $label = $types[$type] ?? 'Work Session';
    $replacement = (bool) $s['is_replacement'];
    $item = [
        'date' => $s['session_date'], 'type' => $replacement ? 'replacement' : (isset($types[$type]) ? $type : 'floor'),
        'title' => $replacement ? 'Replacement · ' . $label : $label,
        'notes' => (string) $s['notes'], 'time' => substr($s['start_time'], 0, 5) . ' – ' . substr($s['end_time'], 0, 5),
        'status' => $replacement ? 'Assigned replacement' : 'Scheduled', 'start' => $start, 'end' => $end,
        'repeat' => $s['frequency'] ? ucfirst($s['frequency']) . ' until ' . $s['repeat_until'] : '',
    ];
    $byDay[$item['date']][] = $item;
    $items[] = $item;
}
foreach ($leaves as $leave) {
    foreach ($days as $day) {
        $date = $day->format('Y-m-d');
        if ($date < $leave['start_date'] || $date > $leave['end_date']) continue;
        $item = ['date' => $date, 'type' => 'leave', 'title' => 'Approved Leave', 'notes' => LeaveRequestService::TYPES[$leave['leave_type']] ?? 'Leave',
            'time' => 'All day', 'status' => 'Approved', 'repeat' => ''];
        $allDay[$date][] = $item;
        $items[] = $item;
    }
}
usort($items, fn($a, $b) => [$a['date'], $a['start'] ?? -1] <=> [$b['date'], $b['start'] ?? -1]);
$legend = $types + ['leave' => 'Approved Leave', 'replacement' => 'Replacement'];
$weekLabel = $monday->format('M j, Y') . ' – ' . $sunday->format('M j, Y');
$search = fn($item) => implode(' ', [$item['title'], $item['notes'], $item['time'], $item['status'], $item['repeat'], $item['date']]);
// Existing data is escaped on output. No private data or other instructors' IDs are sent to this page.
$event = function ($item, $style = '') use ($e, $search) { ?>
    <button type="button" class="ws-event ws-event--<?= $e($item['type']) ?>" style="<?= $e($style) ?>"
        data-search="<?= $e($search($item)) ?>" data-type="<?= $e($item['type']) ?>"
        data-detail="<?= $e(json_encode($item, JSON_INVALID_UTF8_SUBSTITUTE)) ?>"
        aria-label="<?= $e($item['title'] . ', ' . $item['date'] . ', ' . $item['time']) ?>">
        <span class="ws-event-time"><?= $e($item['time']) ?></span>
        <strong><?= $e($item['title']) ?></strong>
        <?php if ($item['notes'] !== ''): ?><span class="ws-event-notes"><?= $e($item['notes']) ?></span><?php endif; ?>
        <span class="ws-event-status"><span></span><?= $e($item['status']) ?></span>
    </button>
<?php }; ?>
<section class="ws-page">
    <div class="ws-page-head">
        <div><h1>My Schedule</h1><p>View your assigned work sessions, approved leave and replacements.</p></div>
        <div class="schedule-header-actions">
            <a href="/portal/schedule/requests" id="btn-request-leave" class="btn-leave-action">Request Leave</a>
            <a class="ws-action" href="/portal/schedule">Today</a>
            <nav class="ws-week-control" aria-label="Week navigation">
                <a class="ws-icon-btn" href="<?= $e($url($monday->modify('-7 days'))) ?>" aria-label="Previous week">←</a>
                <span><?= $e($weekLabel) ?></span>
                <a class="ws-icon-btn" href="<?= $e($url($monday->modify('+7 days'))) ?>" aria-label="Next week">→</a>
            </nav>
        </div>
    </div>
    <div class="ws-calendar-card">
        <div class="ws-calendar-toolbar">
            <div class="ws-calendar-tools">
                <button type="button" class="ws-action" id="ws-view-toggle" aria-pressed="false">List view</button>
                <label for="ws-type">Type</label>
                <select id="ws-type" class="ws-action"><option value="">All types</option>
                    <?php foreach ($legend as $key => $label): ?><option value="<?= $e($key) ?>"><?= $e($label) ?></option><?php endforeach; ?>
                </select>
            </div>
            <label class="ws-calendar-search"><span aria-hidden="true">⌕</span><input type="search" id="scheduleSearch" aria-label="Search schedule" placeholder="Search schedule..."></label>
        </div>
        <p class="ws-feedback" id="ws-empty" role="status"<?= $items ? ' hidden' : '' ?>>No matching sessions or approved leave this week.</p>
        <div id="ws-calendar-view" class="ws-calendar-scroll">
            <div class="ws-calendar-header"><div class="ws-time-header"></div>
                <?php foreach ($days as $day): $current = $day->format('Y-m-d') === $today; ?>
                    <div class="ws-day-header<?= $current ? ' is-current' : '' ?>"><span><?= $e(strtoupper($day->format('D'))) ?></span><strong><?= $e($day->format('j')) ?></strong><?php if ($current): ?><div class="ws-current-indicator"></div><?php endif; ?></div>
                <?php endforeach; ?>
            </div>
            <?php if ($allDay): ?>
                <div class="ws-all-day"><div class="ws-all-day-label">All day</div>
                    <?php foreach ($days as $day): ?><div class="ws-all-day-cell"><?php foreach ($allDay[$day->format('Y-m-d')] ?? [] as $item) $event($item); ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="ws-calendar-body" style="--ws-hours: <?= (int) ($lastHour - $firstHour) ?>">
                <div class="ws-times"><?php for ($hour = $firstHour; $hour < $lastHour; $hour++): ?>
                    <div class="ws-time-label"><?= $e(sprintf('%02d:00', $hour)) ?></div>
                <?php endfor; ?></div>
                <?php foreach ($days as $day): ?>
                    <div class="ws-day-column">
                        <?php for ($hour = $firstHour; $hour < $lastHour; $hour++): ?><div class="ws-hour-line"></div><?php endfor; ?>
                        <?php foreach ($byDay[$day->format('Y-m-d')] ?? [] as $item):
                            $top = ($item['start'] - $firstHour * 60) / 60;
                            $duration = ($item['end'] - $item['start']) / 60;
                            $event($item, sprintf('top:calc(var(--ws-hour) * %.8F);height:calc(var(--ws-hour) * %.8F)', $top, $duration));
                        endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div id="ws-list-view" class="ws-list-view" hidden>
            <?php foreach ($items as $item): ?>
                <div class="ws-list-row" data-schedule-row><span><?= $e($item['date']) ?></span><?php $event($item); ?></div>
            <?php endforeach; ?>
        </div>
        <div class="ws-calendar-legend"><span class="ws-legend-title">LEGEND:</span>
            <?php foreach ($legend as $key => $label): ?><div><i class="ws-dot ws-dot--<?= $e($key) ?>"></i><?= $e($label) ?></div><?php endforeach; ?>
        </div>
    </div>
    <dialog id="ws-detail" class="ws-detail" aria-labelledby="ws-detail-title">
        <h2 id="ws-detail-title"></h2><p id="ws-detail-time"></p><p id="ws-detail-status"></p><p id="ws-detail-repeat"></p><p id="ws-detail-notes"></p>
        <form method="dialog"><button class="ws-action" autofocus>Close</button></form>
    </dialog>
</section>
<script src="/assets/js/instructor-schedule.js"></script>
