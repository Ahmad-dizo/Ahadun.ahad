<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:create')]
#[Description('Create the first Ahadun Ahad administrator account')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = trim((string) $this->ask('Admin name'));
        $email = trim((string) $this->ask('Admin email'));

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Enter a name and a valid email address.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('An account with that email already exists. Use a new admin email.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Admin password (at least 12 characters)');
        $passwordConfirmation = (string) $this->secret('Confirm admin password');

        if (mb_strlen($password) < 12 || $password !== $passwordConfirmation) {
            $this->error('The password must be at least 12 characters and both entries must match.');

            return self::FAILURE;
        }

        $admin = new User([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $admin->is_admin = true;
        $admin->save();

        $this->info('Administrator account created. Keep the password private.');

        return self::SUCCESS;
    }
}
