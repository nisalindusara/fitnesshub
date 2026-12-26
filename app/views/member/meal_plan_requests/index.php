<?php
$pageStyles = ['member/member/_plan-header', 'member/member/_meal-requests'];
/*
 * The member's meal plan requests.
 * $pending   requests still waiting for the instructor (with first_name, last_name, profile_image)
 * $answered  completed requests
 * $flash     ['type' => 'success|error', 'message' => ...] or null
 */
$avatar = function (array $r): string {
    if (!empty($r['profile_image'])) {
        return '<img class="mr-avatar" src="' . htmlspecialchars('/' . ltrim($r['profile_image'], '/')) . '" alt="">';
    }
    $initials = mb_strtoupper(mb_substr($r['first_name'], 0, 1) . mb_substr($r['last_name'], 0, 1));
    return '<span class="mr-avatar" aria-hidden="true">' . htmlspecialchars($initials) . '</span>';
};
$name = fn(array $r) => trim($r['first_name'] . ' ' . $r['last_name']);
$date = fn(?string $ts) => $ts ? date('M j, Y', strtotime($ts)) : '';
?>

<div class="mr-page">
    <div class="page-header mr-header">
        <a href="/member/membership/meal-plan" class="back-btn" aria-label="Back to meal plan">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15.41 7.41L14 6L8 12L14 18L15.41 16.59L10.83 12L15.41 7.41Z" />
            </svg>
        </a>
        <h1 class="page-title">Meal plan requests</h1>
        <?php if ($pending || $answered): ?>
            <a class="mr-btn mr-btn--primary mr-header__action" href="/member/membership/meal-plan/requests/new">New request</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($flash)): ?>
        <p class="mr-flash mr-flash--<?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </p>
    <?php endif; ?>

    <?php if (!$pending && !$answered): ?>
        <section class="mr-card mr-empty">
            <p class="mr-empty__title">Ask an instructor for a meal plan</p>
            <p class="mr-empty__text">Tell them your goal and anything they should know, like allergies or when you train. Your plan shows up under Meal Plan once it's ready.</p>
            <a class="mr-btn mr-btn--primary" href="/member/membership/meal-plan/requests/new">Request a meal plan</a>
        </section>
    <?php endif; ?>

    <?php if ($pending): ?>
        <section class="mr-section" aria-labelledby="mr-pending">
            <h2 class="mr-section__title" id="mr-pending">Waiting for a reply</h2>
            <?php foreach ($pending as $r): ?>
                <article class="mr-card mr-request">
                    <div class="mr-request__who">
                        <?= $avatar($r) ?>
                        <div>
                            <p class="mr-request__name"><?= htmlspecialchars($name($r)) ?></p>
                            <p class="mr-muted">Sent <?= $date($r['requested_at']) ?></p>
                        </div>
                    </div>
                    <dl class="mr-details">
                        <div><dt>Goal</dt><dd><?= htmlspecialchars($r['goal']) ?></dd></div>
                        <?php if (!empty($r['notes'])): ?>
                            <div><dt>Notes</dt><dd class="mr-notes"><?= htmlspecialchars($r['notes']) ?></dd></div>
                        <?php endif; ?>
                    </dl>
                    <div class="mr-request__foot">
                        <p class="mr-status mr-status--waiting">Waiting for <?= htmlspecialchars($r['first_name']) ?> to make your plan</p>
                        <div class="mr-actions">
                            <a class="mr-btn" href="/member/membership/meal-plan/requests/edit?id=<?= (int) $r['id'] ?>">Edit</a>
                            <form method="post" action="/member/membership/meal-plan/requests/cancel" class="mr-cancel-form"
                                  data-instructor="<?= htmlspecialchars($name($r)) ?>">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <button type="submit" class="mr-btn mr-btn--danger-text">Cancel request</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if ($answered): ?>
        <section class="mr-section" aria-labelledby="mr-answered">
            <h2 class="mr-section__title" id="mr-answered">Answered</h2>
            <?php foreach ($answered as $r): ?>
                <article class="mr-card mr-request">
                    <div class="mr-request__who">
                        <?= $avatar($r) ?>
                        <div>
                            <p class="mr-request__name"><?= htmlspecialchars($name($r)) ?></p>
                            <p class="mr-muted">Sent <?= $date($r['requested_at']) ?></p>
                        </div>
                    </div>
                    <dl class="mr-details">
                        <div><dt>Goal</dt><dd><?= htmlspecialchars($r['goal']) ?></dd></div>
                        <?php if (!empty($r['notes'])): ?>
                            <div><dt>Notes</dt><dd class="mr-notes"><?= htmlspecialchars($r['notes']) ?></dd></div>
                        <?php endif; ?>
                    </dl>
                    <div class="mr-request__foot">
                        <?php if ((int) $r['has_plan'] === 1): ?>
                            <p class="mr-status mr-status--done">Plan ready<?= $r['completed_at'] ? ' since ' . $date($r['completed_at']) : '' ?></p>
                            <a class="mr-btn" href="/member/membership/meal-plan">View meal plan</a>
                        <?php else: ?>
                            <p class="mr-status mr-status--removed">Plan removed by <?= htmlspecialchars($r['first_name']) ?></p>
                            <a class="mr-btn" href="/member/membership/meal-plan/requests/new">Ask again</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</div>

<dialog class="mr-dialog" id="mr-cancel-dialog" aria-labelledby="mr-cancel-title">
    <h2 class="mr-dialog__title" id="mr-cancel-title">Cancel this request?</h2>
    <p class="mr-dialog__text"><strong id="mr-cancel-name">Your instructor</strong> won't see it any more. You can send a new one later.</p>
    <div class="mr-dialog__actions">
        <button type="button" class="mr-btn" id="mr-cancel-keep">Keep it</button>
        <button type="button" class="mr-btn mr-btn--danger" id="mr-cancel-confirm">Cancel request</button>
    </div>
</dialog>

<script src="/assets/js/meal-plan-requests.js"></script>
