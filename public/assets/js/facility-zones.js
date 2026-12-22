// Facility zones list: ask before deleting a zone.
// Without JavaScript (or without <dialog> support) the Delete button submits straight away.
(function () {
    const dialog = document.getElementById('fz-delete-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const nameEl = document.getElementById('fz-delete-name');
    const confirmBtn = document.getElementById('fz-delete-confirm');
    const cancelBtn = document.getElementById('fz-delete-cancel');
    let pendingForm = null;

    document.querySelectorAll('.fz-delete-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') return;
            event.preventDefault();
            pendingForm = form;
            nameEl.textContent = form.dataset.zoneName || 'This zone';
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

    // Clicking the backdrop closes the dialog
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener('close', () => {
        pendingForm = null;
    });
})();
