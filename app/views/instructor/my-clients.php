<?php $pageStyles = ['staff/instructor/my-clients']; ?>

<?php
$statusTags = [
    'active' => ['Active', ''],
    'needs_review' => ['Needs review', 'mc-tag--danger'],
    'paused' => ['Paused', ''],
    'new' => ['New', ''],
];

$initials = function (string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1));
};

// Builds list links that keep the current search / filter / sort (defaults are left out of the URL)
$listUrl = function (array $changes) use ($search, $filter, $sort): string {
    $params = array_merge(['q' => $search, 'filter' => $filter, 'sort' => $sort], $changes);
    $params = array_filter($params, fn($value, $key) => !in_array([$key, $value], [['q', ''], ['filter', 'all'], ['sort', 'next'], ['page', 1]], true), ARRAY_FILTER_USE_BOTH);
    return $params ? '?' . http_build_query($params) : '';
};

$adherenceText = fn(array $c) => $c['adherence'] !== null ? $c['adherence'] . '%' : ($c['status'] === 'new' ? 'New' : '—');
?>

<div class="mc-view" data-view="table" id="mc-view">
    <?php if ($flash): ?>
        <div class="mc-flash mc-flash--<?= $flash['type'] ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="mc-head">
        <div>
            <h1 class="mc-title">My Clients</h1>
            <p class="mc-subtitle">
                <?= (int) $stats['active'] ?> active <?= $stats['active'] === 1 ? 'client' : 'clients' ?>.
                <?php if ($stats['needs_review'] > 0): ?>
                    <?= (int) $stats['needs_review'] ?> <?= $stats['needs_review'] === 1 ? 'needs' : 'need' ?> a plan review.
                <?php else: ?>
                    Everyone is on track.
                <?php endif; ?>
            </p>
        </div>
        <a class="mc-btn" href="/portal/clients/export<?= htmlspecialchars($listUrl([])) ?>">Export CSV</a>
    </div>

    <section class="mc-stats">
        <div class="mc-stat">
            <p class="mc-stat__label">Active clients</p>
            <p class="mc-stat__value"><?= (int) $stats['active'] ?></p>
            <p class="mc-stat__meta">+<?= (int) $stats['new_this_week'] ?> this week</p>
        </div>
        <div class="mc-stat">
            <p class="mc-stat__label">Workouts today</p>
            <p class="mc-stat__value"><?= (int) $stats['today'] ?></p>
            <p class="mc-stat__meta"><?= (int) $stats['today_done'] ?> completed, <?= (int) ($stats['today'] - $stats['today_done']) ?> to go</p>
        </div>
        <div class="mc-stat">
            <p class="mc-stat__label">Average adherence</p>
            <p class="mc-stat__value"><?= $stats['avg_adherence'] !== null ? (int) $stats['avg_adherence'] . '%' : '—' ?></p>
            <p class="mc-stat__meta">Last 30 days</p>
        </div>
        <div class="mc-stat <?= $stats['needs_review'] > 0 ? 'mc-stat--alert' : '' ?>">
            <p class="mc-stat__label">Needs review</p>
            <p class="mc-stat__value"><?= (int) $stats['needs_review'] ?></p>
            <p class="mc-stat__meta">Below <?= ClientRosterService::NEEDS_REVIEW_BELOW ?>% adherence</p>
        </div>
    </section>

    <section class="mc-panel">
        <div class="mc-toolbar">
            <form class="mc-search" method="get" action="/portal/clients" role="search" id="mc-search-form">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="rgba(28,28,28,0.4)" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" name="q" id="mc-search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name or email" aria-label="Search clients">
                <?php if ($filter !== 'all'): ?><input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>"><?php endif; ?>
                <?php if ($sort !== 'next'): ?><input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>"><?php endif; ?>
            </form>

            <?php foreach (ClientRosterService::FILTERS as $key => $label): ?>
                <a href="/portal/clients<?= htmlspecialchars($listUrl(['filter' => $key])) ?>" class="mc-chip <?= $filter === $key ? 'is-active' : '' ?>" <?= $filter === $key ? 'aria-current="true"' : '' ?>>
                    <?= htmlspecialchars($label) ?>
                    <span class="mc-chip__count"><?= (int) $filterCounts[$key] ?></span>
                </a>
            <?php endforeach; ?>

            <div class="mc-toolbar__right">
                <div class="mc-sort">
                    <button type="button" class="mc-btn" id="mc-sort-btn" aria-haspopup="true" aria-expanded="false">Sort: <?= htmlspecialchars(ClientRosterService::SORTS[$sort]) ?></button>
                    <div class="mc-sort__menu" id="mc-sort-menu" hidden>
                        <?php foreach (ClientRosterService::SORTS as $key => $label): ?>
                            <a href="/portal/clients<?= htmlspecialchars($listUrl(['sort' => $key])) ?>" <?= $sort === $key ? 'aria-current="true"' : '' ?>><?= htmlspecialchars($label) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button type="button" class="mc-btn mc-btn--square" id="mc-view-toggle" aria-label="Switch to grid view" aria-pressed="false">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="4" width="6" height="6" rx="1"></rect>
                        <rect x="14" y="4" width="6" height="6" rx="1"></rect>
                        <rect x="4" y="14" width="6" height="6" rx="1"></rect>
                        <rect x="14" y="14" width="6" height="6" rx="1"></rect>
                    </svg>
                </button>
            </div>
        </div>

        <?php if (empty($clients)): ?>
            <p class="mc-empty">
                <?php if ($totalClients === 0): ?>
                    You don't have any clients yet.
                <?php else: ?>
                    No clients match your search.
                <?php endif; ?>
            </p>
        <?php else: ?>
            <div class="mc-table-wrap">
                <table class="mc-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Type</th>
                            <th>Program</th>
                            <th>Adherence</th>
                            <th>Next session</th>
                            <th>Status</th>
                            <th><span class="mc-visually-hidden">Manage</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <?php
                            [$statusLabel, $statusClass] = $statusTags[$client['status']];
                            $href = '/portal/clients/workout-plan?member=' . (int) $client['member_id'];
                            ?>
                            <tr data-href="<?= htmlspecialchars($href) ?>">
                                <td>
                                    <div class="mc-client">
                                        <span class="mc-avatar"><?= htmlspecialchars($initials($client['name'])) ?></span>
                                        <div>
                                            <a class="mc-primary mc-client-link" href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($client['name']) ?></a>
                                            <p class="mc-secondary"><?= htmlspecialchars($client['email']) ?></p>
                                            <?php if (!empty($client['flag_title'])): ?>
                                                <p class="mc-flag" title="<?= htmlspecialchars((string) $client['flag_note']) ?>">Flag: <?= htmlspecialchars($client['flag_title']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="mc-tag"><?= htmlspecialchars($client['type_label']) ?></span></td>
                                <td>
                                    <p class="mc-program"><?= htmlspecialchars($client['program']) ?></p>
                                    <p class="mc-secondary"><?= htmlspecialchars($client['program_meta']) ?></p>
                                </td>
                                <td>
                                    <div class="mc-adherence">
                                        <div class="mc-bar">
                                            <?php if ($client['adherence'] !== null): ?>
                                                <div class="mc-bar__fill <?= $client['adherence'] < ClientRosterService::NEEDS_REVIEW_BELOW ? 'mc-bar__fill--low' : '' ?>" style="width: <?= (int) $client['adherence'] ?>%"></div>
                                            <?php endif; ?>
                                        </div>
                                        <span><?= htmlspecialchars($adherenceText($client)) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <p class="mc-program"><?= htmlspecialchars($client['next_session']) ?></p>
                                    <p class="mc-secondary"><?= htmlspecialchars($client['next_session_meta']) ?></p>
                                </td>
                                <td><span class="mc-tag <?= $statusClass ?>"><?= $statusLabel ?></span></td>
                                <td class="mc-manage-cell">
                                    <button type="button" class="mc-btn mc-btn--sm" data-manage
                                            data-member="<?= (int) $client['member_id'] ?>"
                                            data-name="<?= htmlspecialchars($client['name']) ?>"
                                            data-paused="<?= $client['is_paused'] ? '1' : '0' ?>"
                                            data-flag-title="<?= htmlspecialchars((string) $client['flag_title']) ?>"
                                            data-flag-note="<?= htmlspecialchars((string) $client['flag_note']) ?>"
                                            aria-label="Manage <?= htmlspecialchars($client['name']) ?>">Manage</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mc-cards">
                <?php foreach ($clients as $client): ?>
                    <?php [$statusLabel, $statusClass] = $statusTags[$client['status']]; ?>
                    <a class="mc-card" href="/portal/clients/workout-plan?member=<?= (int) $client['member_id'] ?>">
                        <div class="mc-client">
                            <span class="mc-avatar"><?= htmlspecialchars($initials($client['name'])) ?></span>
                            <div>
                                <p class="mc-primary"><?= htmlspecialchars($client['name']) ?></p>
                                <p class="mc-secondary"><?= htmlspecialchars($client['email']) ?></p>
                                <?php if (!empty($client['flag_title'])): ?>
                                    <p class="mc-flag">Flag: <?= htmlspecialchars($client['flag_title']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <p class="mc-program"><?= htmlspecialchars($client['program']) ?></p>
                            <p class="mc-secondary"><?= htmlspecialchars($client['program_meta']) ?></p>
                        </div>
                        <div class="mc-adherence">
                            <div class="mc-bar" style="flex: 1">
                                <?php if ($client['adherence'] !== null): ?>
                                    <div class="mc-bar__fill <?= $client['adherence'] < ClientRosterService::NEEDS_REVIEW_BELOW ? 'mc-bar__fill--low' : '' ?>" style="width: <?= (int) $client['adherence'] ?>%"></div>
                                <?php endif; ?>
                            </div>
                            <span><?= htmlspecialchars($adherenceText($client)) ?></span>
                        </div>
                        <div class="mc-card__row">
                            <span class="mc-secondary"><?= htmlspecialchars($client['next_session']) ?></span>
                            <span class="mc-tag <?= $statusClass ?>"><?= $statusLabel ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mc-footer">
            <span>
                Showing <?= count($clients) ?> of <?= (int) $matchCount ?> <?= $matchCount === $totalClients ? 'clients' : 'matching clients' ?>
                <?php if ($pages > 1): ?>· page <?= (int) $page ?> of <?= (int) $pages ?><?php endif; ?>
            </span>
            <div class="mc-pager">
                <a class="mc-btn" href="/portal/clients<?= htmlspecialchars($listUrl(['page' => $page - 1])) ?>" <?= $page <= 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Previous</a>
                <a class="mc-btn" href="/portal/clients<?= htmlspecialchars($listUrl(['page' => $page + 1])) ?>" <?= $page >= $pages ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Next</a>
            </div>
        </div>
    </section>
</div>

<!-- Manage a client: opened by the Manage button on a row -->
<dialog class="mc-dialog" id="mc-manage" aria-labelledby="mc-manage-title">
    <div class="mc-dialog__head">
        <h2 class="mc-dialog__title" id="mc-manage-title">Manage client</h2>
        <button type="button" class="mc-btn mc-btn--square mc-btn--sm" data-close aria-label="Close">&times;</button>
    </div>

    <section class="mc-dialog__section">
        <h3 class="mc-dialog__label">Status</h3>
        <p class="mc-secondary" id="mc-manage-status-text"></p>
        <form method="post" action="/portal/clients/pause" id="mc-manage-status-form">
            <input type="hidden" name="member_id">
            <button type="submit" class="mc-btn mc-btn--sm" id="mc-manage-status-btn">Pause client</button>
        </form>
    </section>

    <section class="mc-dialog__section">
        <h3 class="mc-dialog__label">Flag</h3>
        <p class="mc-secondary">Something to keep in mind when planning, shown on their row and workout plan.</p>
        <form method="post" action="/portal/clients/flag" class="mc-dialog__form">
            <input type="hidden" name="member_id">
            <label class="mc-dialog__field">
                <span>Title</span>
                <input type="text" name="flag_title" id="mc-flag-title" maxlength="<?= ClientRosterService::FLAG_TITLE_MAX ?>" required placeholder="e.g. Knee injury">
            </label>
            <label class="mc-dialog__field">
                <span>Note <span class="mc-secondary">(optional)</span></span>
                <textarea name="flag_note" id="mc-flag-note" rows="2" maxlength="<?= ClientRosterService::FLAG_NOTE_MAX ?>" placeholder="e.g. No deep squats until cleared by physio"></textarea>
            </label>
            <div class="mc-dialog__row">
                <button type="submit" class="mc-btn mc-btn--sm mc-btn--primary">Save flag</button>
            </div>
        </form>
        <form method="post" action="/portal/clients/unflag" id="mc-unflag-form">
            <input type="hidden" name="member_id">
            <button type="submit" class="mc-btn mc-btn--sm mc-btn--link">Clear flag</button>
        </form>
    </section>

    <section class="mc-dialog__section">
        <h3 class="mc-dialog__label">Remove</h3>
        <p class="mc-secondary">They leave your client list. Their workout plan and history are kept, and you can add them again later.</p>
        <form method="post" action="/portal/clients/remove" id="mc-remove-form">
            <input type="hidden" name="member_id">
            <button type="button" class="mc-btn mc-btn--sm mc-btn--danger-text" id="mc-remove-ask">Remove from my clients</button>
            <div class="mc-dialog__confirm" id="mc-remove-confirm" hidden>
                <p>Remove <strong id="mc-remove-name"></strong>?</p>
                <button type="button" class="mc-btn mc-btn--sm" id="mc-remove-cancel">Keep</button>
                <button type="submit" class="mc-btn mc-btn--sm mc-btn--danger">Yes, remove</button>
            </div>
        </form>
    </section>
</dialog>

<script>
    (function () {
        const view = document.getElementById('mc-view');

        // Whole row opens the client's workout plan
        document.querySelectorAll('.mc-table tbody tr[data-href]').forEach(row => row.addEventListener('click', e => {
            if (e.target.closest('a, button')) return;
            window.location.href = row.dataset.href;
        }));

        // Search runs on the server once typing pauses
        const search = document.getElementById('mc-search');
        const searchForm = document.getElementById('mc-search-form');
        let searchTimer;
        search.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => searchForm.submit(), 500);
        });
        if (search.value) {
            search.focus();
            search.setSelectionRange(search.value.length, search.value.length);
        }

        // Sort menu
        const sortBtn = document.getElementById('mc-sort-btn');
        const sortMenu = document.getElementById('mc-sort-menu');
        sortBtn.addEventListener('click', () => {
            sortMenu.hidden = !sortMenu.hidden;
            sortBtn.setAttribute('aria-expanded', String(!sortMenu.hidden));
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('.mc-sort')) {
                sortMenu.hidden = true;
                sortBtn.setAttribute('aria-expanded', 'false');
            }
        });

        // Table / grid view, remembered in this browser
        const viewToggle = document.getElementById('mc-view-toggle');
        function setView(mode) {
            view.dataset.view = mode;
            viewToggle.classList.toggle('is-active', mode === 'grid');
            viewToggle.setAttribute('aria-pressed', String(mode === 'grid'));
            viewToggle.setAttribute('aria-label', mode === 'grid' ? 'Switch to table view' : 'Switch to grid view');
            try { localStorage.setItem('mc-view', mode); } catch (e) {}
        }
        try { if (localStorage.getItem('mc-view') === 'grid') setView('grid'); } catch (e) {}
        viewToggle.addEventListener('click', () => setView(view.dataset.view === 'grid' ? 'table' : 'grid'));

        // Manage dialog: one dialog, filled in from the row's button
        const dialog = document.getElementById('mc-manage');
        if (dialog && typeof dialog.showModal === 'function') {
            const statusForm = document.getElementById('mc-manage-status-form');
            const statusBtn = document.getElementById('mc-manage-status-btn');
            const statusText = document.getElementById('mc-manage-status-text');
            const unflagForm = document.getElementById('mc-unflag-form');
            const removeAsk = document.getElementById('mc-remove-ask');
            const removeConfirm = document.getElementById('mc-remove-confirm');

            document.querySelectorAll('[data-manage]').forEach(btn => btn.addEventListener('click', () => {
                const d = btn.dataset;
                const paused = d.paused === '1';
                dialog.querySelectorAll('input[name="member_id"]').forEach(input => input.value = d.member);
                document.getElementById('mc-manage-title').textContent = d.name;
                document.getElementById('mc-remove-name').textContent = d.name;

                statusForm.action = paused ? '/portal/clients/resume' : '/portal/clients/pause';
                statusBtn.textContent = paused ? 'Resume client' : 'Pause client';
                statusText.textContent = paused
                    ? 'Paused. They don\'t count as an active client and have no sessions scheduled.'
                    : 'Active. Pause them while they\'re away, injured or on a break.';

                document.getElementById('mc-flag-title').value = d.flagTitle || '';
                document.getElementById('mc-flag-note').value = d.flagNote || '';
                unflagForm.hidden = !d.flagTitle;

                removeAsk.hidden = false;
                removeConfirm.hidden = true;
                dialog.showModal();
            }));

            removeAsk.addEventListener('click', () => { removeAsk.hidden = true; removeConfirm.hidden = false; });
            document.getElementById('mc-remove-cancel').addEventListener('click', () => { removeAsk.hidden = false; removeConfirm.hidden = true; });
            dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
        }
    })();
</script>
