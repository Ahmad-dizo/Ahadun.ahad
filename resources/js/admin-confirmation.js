const dialog = document.querySelector('[data-confirm-dialog]');

if (dialog instanceof HTMLDialogElement) {
    const message = dialog.querySelector('[data-confirm-message]');
    const confirmButton = dialog.querySelector('[data-confirm-accept]');
    const cancelButton = dialog.querySelector('[data-confirm-cancel]');
    let pendingForm = null;
    let triggerElement = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-message')) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;

            return;
        }

        event.preventDefault();
        pendingForm = form;
        triggerElement = form.querySelector('button[type="submit"]');
        message.textContent = form.dataset.confirmMessage;
        confirmButton.textContent = form.dataset.confirmAccept;
        dialog.showModal();
        cancelButton.focus();
    });

    cancelButton.addEventListener('click', () => dialog.close());

    confirmButton.addEventListener('click', () => {
        if (pendingForm instanceof HTMLFormElement) {
            pendingForm.dataset.confirmed = 'true';
            pendingForm.requestSubmit();
        }

        dialog.close();
    });

    dialog.addEventListener('close', () => {
        triggerElement?.focus();
        pendingForm = null;
        triggerElement = null;
    });
}
