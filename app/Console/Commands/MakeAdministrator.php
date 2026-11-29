<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('users:make-administrator {email}')]
#[Description('Promote an existing user to administrator')]
class MakeAdministrator extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('Não existe uma conta com esse email.');

            return self::FAILURE;
        }

        $user->role = UserRole::Administrator;
        $user->save();

        $this->info("{$user->email} é agora administrador.");

        return self::SUCCESS;
    }
}
