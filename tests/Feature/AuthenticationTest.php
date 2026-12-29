<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    // Apply pending migrations only. Each test runs inside a rolled-back transaction.
    protected function migrateDatabases(): void
    {
        $this->artisan('migrate')->assertSuccessful();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_guests_can_open_both_forms_but_cannot_access_accounts_or_admin(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign in');
        $this->get('/register')->assertOk()->assertSee('Create account');
        $this->get('/account')->assertRedirectToRoute('login');
        $this->get('/admin')->assertRedirectToRoute('login');
    }

    public function test_registration_signs_in_a_customer_and_ignores_submitted_roles(): void
    {
        $this->post('/register', [
            'name' => 'Alex Lake',
            'email' => 'alex@example.org',
            'password' => 'unique-password',
            'password_confirmation' => 'unique-password',
            'role' => 'administrator',
        ])->assertRedirectToRoute('account');

        $user = User::where('email', 'alex@example.org')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertTrue(Hash::check('unique-password', $user->password));
        $this->get('/account')->assertOk()->assertSee('Alex Lake');
        $this->get('/admin')->assertForbidden();
    }

    public function test_registration_requires_valid_unique_details_and_matching_passwords(): void
    {
        $user = User::factory()->create();
        $this->post('/register', ['email' => 'bad', 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/register', ['name' => 'Alex', 'email' => $user->email, 'password' => 'unique-password', 'password_confirmation' => 'different'])
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_registration_rejects_passwords_that_bcrypt_would_truncate(): void
    {
        $password = str_repeat('ė', 37);
        $this->post('/register', [
            'name' => 'Alex Lake',
            'email' => 'alex@example.org',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'alex@example.org']);
    }

    public function test_login_and_logout_protect_the_account(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirectToRoute('account');
        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirectToRoute('account');
        $this->post('/logout')->assertRedirectToRoute('login');
        $this->assertGuest();
        $this->get('/account')->assertRedirectToRoute('login');
    }

    public function test_failed_login_is_throttled(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_administrator_can_access_admin_after_login(): void
    {
        $user = User::factory()->create(['role' => UserRole::Administrator]);
        $this->get('/admin')->assertRedirectToRoute('login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirectToRoute('admin');
        $this->get('/admin')->assertOk()->assertSee('Administration');
    }
}
