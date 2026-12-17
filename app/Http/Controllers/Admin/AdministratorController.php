<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdministratorAccountActionRequest;
use App\Http\Requests\Admin\StoreAdministratorRequest;
use App\Http\Requests\Admin\TransferSuperAdminRequest;
use App\Models\AdminActivity;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdministratorController extends Controller
{
    public function index(): View
    {
        return view('admin.administrators.index', [
            'administrators' => User::query()->where('is_admin', true)->orderBy('name')->get(),
            'activities' => AdminActivity::query()->latest()->paginate(25),
        ]);
    }

    public function store(StoreAdministratorRequest $request): RedirectResponse
    {
        $validated = $request->safe()->only(['name', 'email', 'password']);
        $wasPromoted = DB::transaction(function () use ($request, $validated): bool {
            $administrator = User::query()
                ->where('email', $validated['email'])
                ->lockForUpdate()
                ->first();

            if ($administrator?->is_admin) {
                throw ValidationException::withMessages([
                    'email' => __('admin.admin_email_in_use'),
                ]);
            }

            $wasPromoted = $administrator !== null;
            $administrator ??= User::query()->make();
            $administrator->forceFill([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'is_admin' => true,
                'is_super_admin' => false,
                'is_active' => true,
                'must_change_password' => true,
            ])->save();

            AdminActivity::record(
                $request->user(),
                $wasPromoted ? 'administrator_promoted' : 'administrator_created',
                $administrator,
                $administrator->name,
                $wasPromoted
                    ? ['name', 'role', 'password', 'is_active', 'must_change_password']
                    : ['name', 'email', 'role', 'must_change_password'],
            );

            return $wasPromoted;
        });

        return redirect()->route('admin.administrators.index')->with(
            'status',
            __($wasPromoted ? 'admin.administrator_promoted' : 'admin.administrator_created'),
        );
    }

    public function transferSuperAdmin(TransferSuperAdminRequest $request, User $administrator): RedirectResponse
    {
        if ($administrator->is($request->user())) {
            throw ValidationException::withMessages([
                'administrator' => __('admin.cannot_transfer_to_self'),
            ]);
        }

        DB::transaction(function () use ($request, $administrator): void {
            $currentSuperAdmin = User::query()->lockForUpdate()->findOrFail($request->user()->getKey());
            $newSuperAdmin = User::query()->lockForUpdate()->findOrFail($administrator->getKey());
            $currentSuperAdmins = User::query()->where('is_super_admin', true)->lockForUpdate()->get();

            abort_unless($currentSuperAdmin->is_super_admin && $currentSuperAdmins->count() === 1, 409);

            if (! $newSuperAdmin->is_admin) {
                throw ValidationException::withMessages([
                    'administrator' => __('admin.transfer_target_not_admin'),
                ]);
            }

            if (! $newSuperAdmin->is_active) {
                throw ValidationException::withMessages([
                    'administrator' => __('admin.transfer_target_blocked'),
                ]);
            }

            if ($newSuperAdmin->is_super_admin) {
                throw ValidationException::withMessages([
                    'administrator' => __('admin.transfer_target_is_super_admin'),
                ]);
            }

            $newSuperAdmin->forceFill(['is_super_admin' => true])->save();
            $currentSuperAdmin->forceFill(['is_super_admin' => false])->save();

            AdminActivity::record(
                $currentSuperAdmin,
                'super_admin_transferred',
                $newSuperAdmin,
                $newSuperAdmin->name,
                ['is_super_admin'],
            );
        });

        return redirect()->route('admin.administrators.index')->with('status', __('admin.super_admin_transferred'));
    }

    public function block(AdministratorAccountActionRequest $request, User $administrator): RedirectResponse
    {
        DB::transaction(function () use ($request, $administrator): void {
            $target = $this->lockManageableAdministrator($request, $administrator);
            $target->forceFill(['is_active' => false])->save();

            AdminActivity::record($request->user(), 'administrator_blocked', $target, $target->name, ['is_active']);
        });

        return redirect()->route('admin.administrators.index')->with('status', __('admin.administrator_blocked'));
    }

    public function unblock(AdministratorAccountActionRequest $request, User $administrator): RedirectResponse
    {
        DB::transaction(function () use ($request, $administrator): void {
            $target = $this->lockManageableAdministrator($request, $administrator);
            $target->forceFill(['is_active' => true])->save();

            AdminActivity::record($request->user(), 'administrator_unblocked', $target, $target->name, ['is_active']);
        });

        return redirect()->route('admin.administrators.index')->with('status', __('admin.administrator_unblocked'));
    }

    public function destroy(AdministratorAccountActionRequest $request, User $administrator): RedirectResponse
    {
        DB::transaction(function () use ($request, $administrator): void {
            $target = $this->lockManageableAdministrator($request, $administrator);

            AdminActivity::record($request->user(), 'administrator_deleted', $target, $target->name, ['deleted']);
            $target->delete();
        });

        return redirect()->route('admin.administrators.index')->with('status', __('admin.administrator_deleted'));
    }

    private function lockManageableAdministrator(AdministratorAccountActionRequest $request, User $administrator): User
    {
        $actor = User::query()->lockForUpdate()->findOrFail($request->user()->getKey());
        $target = User::query()->lockForUpdate()->findOrFail($administrator->getKey());

        abort_unless($actor->is_super_admin && $actor->is_active, 403);
        abort_unless($target->is_admin && ! $target->is_super_admin && ! $target->is($actor), 404);

        return $target;
    }
}
