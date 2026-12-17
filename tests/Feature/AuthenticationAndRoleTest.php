<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_login_page_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Sistem Arsip');
    }

    public function test_user_can_login_with_valid_credentials_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'pegawai@arsipdigital.test',
            'password' => Hash::make('rahasia123'),
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'pegawai@arsipdigital.test',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'nonaktif@arsipdigital.test',
            'password' => Hash::make('rahasia123'),
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'nonaktif@arsipdigital.test',
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_manage_users_while_regular_user_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $regularUser = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($regularUser)
            ->get('/users')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/users')
            ->assertOk()
            ->assertSee($regularUser->email);

        $this->actingAs($admin)
            ->post('/users', [
                'name' => 'Pegawai Baru',
                'email' => 'baru@arsipdigital.test',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
                'role' => User::ROLE_USER,
                'department' => 'Hukum',
                'is_active' => '1',
            ])
            ->assertRedirect('/users');

        $created = User::where('email', 'baru@arsipdigital.test')->first();
        $this->assertNotNull($created);
        $this->assertTrue(Hash::check('secret123', $created->password));
    }

    public function test_admin_cannot_delete_self_or_user_with_documents(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create();
        Document::factory()->create(['uploaded_by' => $owner->id]);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $owner))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $owner->id]);
    }
}
