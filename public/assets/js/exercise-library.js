// Exercise library: ask before removing an exercise, and say how many current plans use it.
// Without JavaScript (or without <dialog> support) the Remove button submits straight away.
(function () {
    const dialog = document.getElementById('xl-remove-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const nameEl = document.getElementById('xl-remove-name');
    const plansEl = document.getElementById('xl-remove-plans');
    const confirmBtn = document.getElementById('xl-remove-confirm');
    const cancelBtn = document.getElementById('xl-remove-cancel');
    let pendingForm = null;

    document.querySelectorAll('.xl-remove-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') return;
            event.preventDefault();
            pendingForm = form;

            const plans = parseInt(form.dataset.plans || '0', 10);
            nameEl.textContent = form.dataset.name || 'This exercise';
            plansEl.textContent = plans > 0
                ? `It stays in the ${plans} current plan${plans === 1 ? '' : 's'} that use it, but instructors will be asked to swap it out next time they save one.`
                : 'No current plan uses it.';

            dialog.showModal();
            cancelBtn.focus();
        });
    });

    confirmBtn.addEventListener('click', () => {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = '1';
        confirmBtn.disabled = true;
        pendingForm.submit();
    });

    cancelBtn.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener('close', () => {
        pendingForm = null;
    });
})();
