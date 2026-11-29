<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MakeAdministratorTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_command_promotes_an_existing_user_to_administrator(): void
    {
        $user = User::factory()->create(['email' => 'promote@example.com']);

        $this->artisan('users:make-administrator', ['email' => $user->email])
            ->expectsOutputToContain('é agora administrador.')
            ->assertSuccessful();

        $this->assertSame(UserRole::Administrator, $user->fresh()->role);
    }

    public function test_command_fails_for_an_unknown_email(): void
    {
        $this->artisan('users:make-administrator', ['email' => 'missing@example.com'])
            ->expectsOutputToContain('Não existe uma conta')
            ->assertFailed();
    }
}
