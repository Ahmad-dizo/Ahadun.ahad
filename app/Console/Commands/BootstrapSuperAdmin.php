<?php

namespace App\Console\Commands;

use App\Models\AdminActivity;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

#[Signature('admin:bootstrap-super-admin')]
#[Description('Promote an existing admin account to the first super admin')]
class BootstrapSuperAdmin extends Command
{
    public function handle(): int
    {
        if (User::query()->where('is_super_admin', true)->exists()) {
            $this->error('A super admin already exists. Transfer the role from the admin portal.');

            return self::FAILURE;
        }

        $email = trim((string) $this->ask('Existing admin email'));
        $user = User::query()->where('email', $email)->where('is_admin', true)->first();

        if (! $user) {
            $this->error('No admin account was found for that email.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Confirm that admin account password');

        if (! Hash::check($password, $user->password)) {
            $this->error('The account password is incorrect.');

            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($user): void {
                $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

                if (User::query()->where('is_super_admin', true)->lockForUpdate()->exists()) {
                    throw new \RuntimeException('A super admin was created during setup.');
                }

                $lockedUser->forceFill(['is_super_admin' => true])->save();
                AdminActivity::record($lockedUser, 'super_admin_bootstrapped', $lockedUser, $lockedUser->name, ['is_super_admin']);
            });
        } catch (\RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Super admin access is now enabled for this account.');

        return self::SUCCESS;
    }
}
