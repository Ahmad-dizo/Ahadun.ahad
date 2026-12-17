<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangeOwnPasswordRequest;
use App\Models\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('admin.password.edit');
    }

    public function update(ChangeOwnPasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $newPassword = $request->validated('password');

        $user->forceFill([
            'password' => $newPassword,
            'must_change_password' => false,
        ])->save();
        Auth::logoutOtherDevices($newPassword);
        $request->session()->regenerate();

        AdminActivity::record($user, 'password_changed', $user, $user->name, ['password', 'must_change_password']);

        return redirect()->route('admin.dashboard')->with('status', __('admin.password_changed'));
    }
}
