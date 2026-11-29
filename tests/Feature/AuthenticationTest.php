<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_creates_and_authenticates_a_customer(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Joana Silva',
            'email' => 'joana@example.com',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'role' => UserRole::Administrator->value,
        ]);

        $response->assertRedirectToRoute('products.index');
        $user = User::query()->where('email', 'joana@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertTrue(Hash::check('StrongPassword123!', $user->password));
    }

    public function test_registration_rejects_unconfirmed_passwords(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Joana Silva',
            'email' => 'joana@example.com',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ]);

        $response->assertRedirectBackWithErrors(['password']);
        $this->assertDatabaseMissing('users', ['email' => 'joana@example.com']);
        $this->assertGuest();
    }

    public function test_customer_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'CorrectPassword123!',
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => 'customer@example.com',
            'password' => 'CorrectPassword123!',
        ]);

        $loginResponse->assertRedirectToRoute('products.index');
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirectToRoute('products.index');
        $this->assertGuest();
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'CorrectPassword123!',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'customer@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertRedirectBackWithErrors(['email']);
        $this->assertGuest();
    }

    public function test_customer_can_open_their_account_page(): void
    {
        $customer = User::factory()->create([
            'name' => 'Cliente Casa Forma',
            'email' => 'customer@example.com',
        ]);

        $response = $this->actingAs($customer)->get(route('account.show'));

        $response->assertOk();
        $response->assertSeeText('Cliente Casa Forma');
        $response->assertSeeText('customer@example.com');
    }

    public function test_administrator_can_open_the_admin_dashboard(): void
    {
        $administrator = User::factory()->create();
        $administrator->role = UserRole::Administrator;
        $administrator->save();

        $response = $this->actingAs($administrator)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSeeText('Produtos');
        $response->assertSeeText('Categorias');
    }

    public function test_administrator_is_forbidden_from_customer_account_page(): void
    {
        $administrator = User::factory()->create();
        $administrator->role = UserRole::Administrator;
        $administrator->save();

        $response = $this->actingAs($administrator)->get(route('account.show'));

        $response->assertForbidden();
    }

    public function test_login_attempts_are_limited_per_email_and_ip(): void
    {
        User::factory()->create(['email' => 'limited@example.com']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $response = $this->post(route('login.store'), [
                'email' => 'limited@example.com',
                'password' => 'WrongPassword123!',
            ]);

            $response->assertRedirectBackWithErrors(['email']);
        }

        $response = $this->post(route('login.store'), [
            'email' => 'limited@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertTooManyRequests();
    }
}
