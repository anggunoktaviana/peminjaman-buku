<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_new_registrations_wait_for_admin_approval(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'nis' => '2026001',
            'kelas' => 'XII IPA 1',
            'email' => 'siswa.baru@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'siswa.baru@example.com',
            'role' => 'siswa',
            'is_approved' => false,
            'approval_status' => 'pending',
        ]);
    }

    public function test_unapproved_users_cannot_authenticate(): void
    {
        $user = User::factory()->create([
            'is_approved' => false,
            'approval_status' => 'pending',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_admin_can_approve_a_pending_student_registration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'siswa',
            'is_approved' => false,
            'approval_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee($student->email)
            ->assertSee('Tidak disetujui');

        $this->actingAs($admin)
            ->patch(route('admin.registrations.approve', $student))
            ->assertRedirect(route('admin.registrations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_approved' => true,
            'approval_status' => 'approved',
        ]);
    }

    public function test_admin_can_reject_a_pending_student_registration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'siswa',
            'is_approved' => false,
            'approval_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.registrations.reject', $student))
            ->assertRedirect(route('admin.registrations.index'))
            ->assertSessionHas('success', "Akun {$student->name} tidak disetujui.");

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_approved' => false,
            'approval_status' => 'rejected',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.registrations.index'))
            ->assertDontSee($student->email);
    }

    public function test_rejected_users_receive_a_rejection_message_when_logging_in(): void
    {
        $user = User::factory()->create([
            'is_approved' => false,
            'approval_status' => 'rejected',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Permohonan akun Anda tidak disetujui oleh admin.');

        $this->assertGuest();
    }

    public function test_rejected_student_can_resubmit_account_approval_request(): void
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'is_approved' => false,
            'approval_status' => 'rejected',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Permohonan akun ditolak? Ajukan ulang');

        $this->post(route('approval.resubmit'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Permohonan akun berhasil dikirim ulang dan sedang menunggu persetujuan admin.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_approved' => false,
            'approval_status' => 'pending',
        ]);
        $this->assertGuest();
    }

    public function test_account_cannot_be_resubmitted_with_an_invalid_password(): void
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'is_approved' => false,
            'approval_status' => 'rejected',
        ]);

        $this->post(route('approval.resubmit'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Email/password tidak cocok atau akun tidak dapat diajukan ulang.');

        $this->assertSame('rejected', $user->fresh()->approval_status);
        $this->assertFalse($user->fresh()->is_approved);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
