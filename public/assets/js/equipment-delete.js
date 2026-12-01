// Equipment-module list pages: ask before deleting a row.
// Each Delete button sits in a <form class="eq-delete-form" data-item-name="...">, and the
// page has one <dialog id="eq-delete-dialog">. Without JavaScript (or without <dialog>
// support) the Delete button submits straight away.
(function () {
    const dialog = document.getElementById('eq-delete-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const nameEl = document.getElementById('eq-delete-name');
    const confirmBtn = document.getElementById('eq-delete-confirm');
    const cancelBtn = document.getElementById('eq-delete-cancel');
    let pendingForm = null;

    document.querySelectorAll('.eq-delete-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') return;
            event.preventDefault();
            pendingForm = form;
            nameEl.textContent = form.dataset.itemName || 'This item';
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
