@extends('admin.layout')

@section('title', __('admin.manage_administrators'))

@section('content')
    <main class="admin-dashboard">
        <header class="admin-topbar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img class="admin-brand-logo" src="{{ asset('images/logo.png') }}" alt="">
                <span class="admin-brand-wordmark"><strong>Ahadun Ahad</strong><small>Design &amp; Engineering Studio</small></span>
            </a>
            <div class="admin-topbar-actions">
                @include('admin.partials.language-switch')
                <a class="admin-action admin-action--quiet" href="{{ route('admin.dashboard') }}">{{ __('admin.back_to_dashboard') }}</a>
            </div>
        </header>

        <section class="admin-page-heading">
            <div>
                <p class="admin-eyebrow">{{ __('admin.account_security') }}</p>
                <h1>{{ __('admin.manage_administrators') }}</h1>
                <p class="admin-intro">{{ __('admin.super_admin_intro') }}</p>
            </div>
        </section>

        @if (session('status'))
            <p class="admin-notice" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="admin-notice admin-notice--error" role="alert">
                <strong>{{ __('admin.validation_problem') }}</strong>
                <ul>
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="admin-panel" aria-labelledby="admin-create-title">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-create-title">{{ __('admin.create_administrator') }}</h2>
                    <p>{{ __('admin.create_administrator_intro') }}</p>
                    <p class="admin-field-hint">{{ __('admin.create_or_promote_administrator_hint') }}</p>
                </div>
            </div>
            <form class="admin-project-form" method="POST" action="{{ route('admin.administrators.store') }}">
                @csrf
                <div class="admin-form-grid">
                    <div class="admin-field">
                        <label for="name">{{ __('admin.administrator_name') }}</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
                        @error('name')<p class="admin-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="email">{{ __('admin.email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')<p class="admin-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="password">{{ __('admin.temporary_password') }}</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required>
                        <p class="admin-field-hint">{{ __('admin.password_policy') }}</p>
                        @error('password')<p class="admin-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="admin-field">
                        <label for="password_confirmation">{{ __('admin.confirm_temporary_password') }}</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    </div>
                    <div class="admin-field admin-field--wide">
                        <label for="current_password">{{ __('admin.confirm_with_password') }}</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                        @error('current_password')<p class="admin-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="admin-form-actions">
                    <button class="admin-submit" type="submit">{{ __('admin.create_administrator') }}</button>
                </div>
            </form>
        </section>

        <section class="admin-panel" aria-labelledby="admin-list-title" style="margin-top: 1.25rem">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-list-title">{{ __('admin.administrator_accounts') }}</h2>
                    <p>{{ __('admin.transfer_super_admin_hint') }}</p>
                </div>
            </div>
            <div class="admin-project-list">
                @foreach ($administrators as $administrator)
                    <article class="admin-project-card">
                        <div class="admin-project-copy">
                            <div class="admin-project-title-row">
                                <h3>{{ $administrator->name }}</h3>
                                <span class="admin-status {{ $administrator->is_super_admin ? 'admin-status--published' : '' }}">
                                    {{ $administrator->is_super_admin ? __('admin.super_admin_role') : __('admin.admin_role') }}
                                </span>
                                @if (! $administrator->is_super_admin)
                                    <span class="admin-status {{ $administrator->is_active ? 'admin-status--published' : 'admin-status--blocked' }}">
                                        {{ $administrator->is_active ? __('admin.account_active') : __('admin.account_blocked') }}
                                    </span>
                                    @if ($administrator->must_change_password)
                                        <span class="admin-status">{{ __('admin.password_change_pending') }}</span>
                                    @endif
                                @endif
                            </div>
                            <p>{{ $administrator->email }}</p>
                        </div>
                        @if (! $administrator->is_super_admin)
                            <div class="admin-project-actions admin-administrator-actions">
                                <form method="POST" action="{{ route('admin.administrators.transfer-super-admin', $administrator) }}" data-confirm-message="{{ __('admin.confirm_transfer_super_admin') }}" data-confirm-accept="{{ __('admin.transfer_super_admin') }}">
                                    @csrf
                                    <label class="admin-field-hint" for="transfer_password_{{ $administrator->id }}">{{ __('admin.confirm_with_password') }}</label>
                                    <input class="admin-account-password" id="transfer_password_{{ $administrator->id }}" name="current_password" type="password" autocomplete="current-password" required>
                                    <button class="admin-delete" type="submit">{{ __('admin.transfer_super_admin') }}</button>
                                </form>
                                @if ($administrator->is_active)
                                    <form method="POST" action="{{ route('admin.administrators.block', $administrator) }}" data-confirm-message="{{ __('admin.confirm_block_administrator') }}" data-confirm-accept="{{ __('admin.block_administrator') }}">
                                        @csrf
                                        <label class="admin-field-hint" for="block_password_{{ $administrator->id }}">{{ __('admin.confirm_with_password') }}</label>
                                        <input class="admin-account-password" id="block_password_{{ $administrator->id }}" name="current_password" type="password" autocomplete="current-password" required>
                                        <button class="admin-delete" type="submit">{{ __('admin.block_administrator') }}</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.administrators.unblock', $administrator) }}">
                                        @csrf
                                        <label class="admin-field-hint" for="unblock_password_{{ $administrator->id }}">{{ __('admin.confirm_with_password') }}</label>
                                        <input class="admin-account-password" id="unblock_password_{{ $administrator->id }}" name="current_password" type="password" autocomplete="current-password" required>
                                        <button class="admin-action" type="submit">{{ __('admin.unblock_administrator') }}</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.administrators.destroy', $administrator) }}" data-confirm-message="{{ __('admin.confirm_delete_administrator') }}" data-confirm-accept="{{ __('admin.delete_administrator') }}">
                                    @csrf
                                    @method('DELETE')
                                    <label class="admin-field-hint" for="delete_password_{{ $administrator->id }}">{{ __('admin.confirm_with_password') }}</label>
                                    <input class="admin-account-password" id="delete_password_{{ $administrator->id }}" name="current_password" type="password" autocomplete="current-password" required>
                                    <button class="admin-delete" type="submit">{{ __('admin.delete_administrator') }}</button>
                                </form>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        <section class="admin-panel" aria-labelledby="admin-activity-title" style="margin-top: 1.25rem">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="admin-activity-title">{{ __('admin.activity_log') }}</h2>
                    <p>{{ __('admin.activity_log_intro') }}</p>
                </div>
            </div>
            @if ($activities->isEmpty())
                <p>{{ __('admin.activity_log_empty') }}</p>
            @else
                <div class="admin-project-list">
                    @foreach ($activities as $activity)
                        <article class="admin-project-card">
                            <div class="admin-project-copy">
                                <div class="admin-project-title-row">
                                    <h3>{{ __('admin.activity_events.'.$activity->event) }}</h3>
                                    <span class="admin-status">{{ $activity->created_at->timezone('Africa/Dar_es_Salaam')->format('d/m/Y H:i:s') }}</span>
                                </div>
                                <p>{{ $activity->actor_name }} ({{ $activity->actor_email }})</p>
                                @if ($activity->subject_label)
                                    <p>{{ __('admin.activity_subject') }}: {{ $activity->subject_label }}</p>
                                @endif
                                @if ($activity->changed_fields)
                                    <p>{{ __('admin.changed_fields') }}: {{ collect($activity->changed_fields)->map(fn (string $field): string => __('admin.audit_fields.'.$field))->join(', ') }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="admin-form-actions">{{ $activities->links() }}</div>
            @endif
        </section>
    </main>
@endsection
