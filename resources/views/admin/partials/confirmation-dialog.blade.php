<dialog class="admin-confirm-dialog" data-confirm-dialog aria-labelledby="admin-confirm-title" aria-describedby="admin-confirm-message">
    <div class="admin-confirm-dialog__content">
        <span class="admin-confirm-dialog__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 9v4m0 4h.01" />
                <path d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z" />
            </svg>
        </span>
        <h2 id="admin-confirm-title">{{ __('admin.confirmation_title') }}</h2>
        <p id="admin-confirm-message" data-confirm-message></p>
        <div class="admin-confirm-dialog__actions">
            <button class="admin-action admin-action--quiet" type="button" data-confirm-cancel>{{ __('admin.stay_here') }}</button>
            <button class="admin-logout" type="button" data-confirm-accept>{{ __('admin.confirm_action') }}</button>
        </div>
    </div>
</dialog>
