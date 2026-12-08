<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Http\Livewire\Auth\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AttendancePdfAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_downloading_attendance_pdf(): void
    {
        $this->get(route('rekap.presensi.pdf'))
            ->assertRedirect(route('filament.auth.login'));
    }

    public function test_signed_in_staff_can_download_attendance_pdf(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('rekap.presensi.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            Livewire::test(Login::class)
                ->set('email', $user->email)
                ->set('password', 'wrong-password')
                ->call('authenticate')
                ->assertHasErrors(['email']);
        }

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['email'])
            ->assertSee('Too many login attempts');

        $this->assertGuest();
    }
}
