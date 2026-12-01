<?php
/*
 * Send / edit a meal plan request. Included by create.php and edit.php.
 * $mode         'create' | 'edit'
 * $old          submitted or saved values (instructor_id, goal, notes, id)
 * $errors       [field => message]
 * $instructors  staff with the instructor role
 * $goals        list of goal labels
 * $maxNotes     int
 */
$isEdit = $mode === 'edit';
$selectedInstructor = (int) ($old['instructor_id'] ?? 0);
$selectedGoal = (string) ($old['goal'] ?? '');
$error = fn(string $key) => isset($errors[$key])
    ? '<p class="mr-error" id="' . $key . '-error">' . htmlspecialchars($errors[$key]) . '</p>'
    : '';
$invalid = fn(string $key) => isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : '';
?>

<div class="mr-page">
    <div class="page-header">
        <a href="/member/membership/meal-plan/requests" class="back-btn" aria-label="Back to my requests">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15.41 7.41L14 6L8 12L14 18L15.41 16.59L10.83 12L15.41 7.41Z" />
            </svg>
        </a>
        <h1 class="page-title"><?= $isEdit ? 'Edit request' : 'Request a meal plan' ?></h1>
    </div>

    <?php if ($errors): ?>
        <p class="mr-flash mr-flash--error" role="alert">Check the highlighted parts and try again.</p>
    <?php endif; ?>

    <form method="post" action="/member/membership/meal-plan/requests/<?= $isEdit ? 'update' : 'store' ?>" novalidate class="mr-form">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) ($old['id'] ?? 0) ?>">
        <?php endif; ?>

        <section class="mr-section">
            <h2 class="mr-section__title" id="instructor-label">Who should make it?</h2>
            <div class="mr-card">
                <?php if (!$instructors): ?>
                    <p class="mr-muted">There are no instructors to ask right now. Please check with the front desk.</p>
                <?php else: ?>
                    <div class="mr-choices" role="radiogroup" aria-labelledby="instructor-label"<?= $invalid('instructor_id') ?>>
                        <?php foreach ($instructors as $i): ?>
                            <?php
                            $initials = mb_strtoupper(mb_substr($i['first_name'], 0, 1) . mb_substr($i['last_name'], 0, 1));
                            ?>
                            <label class="mr-choice">
                                <input type="radio" name="instructor_id" value="<?= (int) $i['id'] ?>" <?= $selectedInstructor === (int) $i['id'] ? 'checked' : '' ?>>
                                <?php if (!empty($i['profile_image'])): ?>
                                    <img class="mr-avatar" src="<?= htmlspecialchars('/' . ltrim($i['profile_image'], '/')) ?>" alt="">
                                <?php else: ?>
                                    <span class="mr-avatar" aria-hidden="true"><?= htmlspecialchars($initials) ?></span>
                                <?php endif; ?>
                                <span class="mr-choice__name"><?= htmlspecialchars(trim($i['first_name'] . ' ' . $i['last_name'])) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?= $error('instructor_id') ?>
            </div>
        </section>

        <section class="mr-section">
            <h2 class="mr-section__title">About you</h2>
            <div class="mr-card mr-fields">
                <div class="mr-field">
                    <label class="mr-label" for="goal">Main goal</label>
                    <select class="mr-input<?= isset($errors['goal']) ? ' is-invalid' : '' ?>" id="goal" name="goal"<?= $invalid('goal') ?>>
                        <option value="">Choose a goal</option>
                        <?php foreach ($goals as $goal): ?>
                            <option value="<?= htmlspecialchars($goal) ?>" <?= $selectedGoal === $goal ? 'selected' : '' ?>><?= htmlspecialchars($goal) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $error('goal') ?>
                </div>

                <div class="mr-field">
                    <label class="mr-label" for="notes">Anything they should know? <span class="mr-optional">(optional)</span></label>
                    <textarea class="mr-input<?= isset($errors['notes']) ? ' is-invalid' : '' ?>" id="notes" name="notes" rows="4" maxlength="<?= (int) $maxNotes ?>"
                              placeholder="e.g. Vegetarian, lactose intolerant, I train at 6 PM on weekdays"<?= $invalid('notes') ?>><?= htmlspecialchars((string) ($old['notes'] ?? '')) ?></textarea>
                    <?= $error('notes') ?: '<p class="mr-hint">Allergies, foods you avoid, your budget, when you train.</p>' ?>
                </div>
            </div>
        </section>

        <div class="mr-form-actions">
            <a class="mr-btn" href="/member/membership/meal-plan/requests">Cancel</a>
            <button type="submit" class="mr-btn mr-btn--primary"><?= $isEdit ? 'Save changes' : 'Send request' ?></button>
        </div>
    </form>
</div>
