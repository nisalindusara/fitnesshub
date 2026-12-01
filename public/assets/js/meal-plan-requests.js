// Member meal plan requests: ask before cancelling a request.
// Without JavaScript (or without <dialog> support) the button cancels straight away.
(function () {
    const dialog = document.getElementById('mr-cancel-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const nameEl = document.getElementById('mr-cancel-name');
    const confirmBtn = document.getElementById('mr-cancel-confirm');
    const keepBtn = document.getElementById('mr-cancel-keep');
    let pendingForm = null;

    document.querySelectorAll('.mr-cancel-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') return;
            event.preventDefault();
            pendingForm = form;
            nameEl.textContent = form.dataset.instructor || 'Your instructor';
            dialog.showModal();
            keepBtn.focus();
        });
    });

    confirmBtn.addEventListener('click', () => {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = '1';
        confirmBtn.disabled = true;
        pendingForm.submit();
    });

    keepBtn.addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener('close', () => {
        pendingForm = null;
    });
})();
