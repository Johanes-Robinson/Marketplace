<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'customer',
            'phone' => '081234567890',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));

        $user = User::where('email', 'test@example.com')->firstOrFail();

        Notification::assertSentTo($user, VerifyEmailNotification::class);
    }

    public function test_registration_validation_reason_is_visible_and_input_is_kept(): void
    {
        $this->from(route('register'))
            ->followingRedirects()
            ->post(route('register.store'), [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'customer',
                'phone' => '123',
            ])
            ->assertOk()
            ->assertSee('Pendaftaran belum dapat diproses')
            ->assertSee('Nomor WhatsApp harus terdiri dari 10 sampai 15 digit angka')
            ->assertSee('value="123"', false);
    }

    public function test_lecturer_can_register_with_binus_ac_id(): void
    {
        Notification::fake();
        $this->createLecturerMaster('D9401');

        $this->post('/register', $this->lecturerPayload([
            'lecturer_id' => 'D9401',
            'email' => 'dosen@binus.ac.id',
            'faculty' => 'School of Computer Science',
        ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('verification.notice', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'custom_id' => 'D9401',
            'email' => 'dosen@binus.ac.id',
            'role' => 'lecturer',
            'Faculty' => 'School of Computer Science',
        ]);
    }

    public function test_lecturer_can_register_with_binus_edu(): void
    {
        Notification::fake();
        $this->createLecturerMaster('D9402');

        $this->post('/register', $this->lecturerPayload([
            'lecturer_id' => 'D9402',
            'email' => 'dosen@binus.edu',
            'faculty' => 'School of Computer Science',
        ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('verification.notice', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'custom_id' => 'D9402',
            'email' => 'dosen@binus.edu',
            'role' => 'lecturer',
        ]);
    }

    public function test_lecturer_cannot_register_with_another_domain(): void
    {
        $this->createLecturerMaster('D9403');

        $this->from(route('register'))
            ->post('/register', $this->lecturerPayload([
                'lecturer_id' => 'D9403',
                'email' => 'dosen@gmail.com',
                'faculty' => 'School of Computer Science',
            ]))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Email dosen wajib menggunakan domain @binus.ac.id atau @binus.edu.',
            ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'dosen@gmail.com']);
    }

    private function createLecturerMaster(string $lecturerId): void
    {
        DB::table('lecture_master')->insert([
            'lecture_id' => $lecturerId,
            'username' => 'Dosen '.$lecturerId,
            'faculty' => 'School of Computer Science',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function lecturerPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Dosen Penguji',
            'email' => 'dosen@binus.ac.id',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'lecturer',
            'phone' => '081234567890',
            'lecturer_id' => 'D9401',
            'faculty' => 'School of Computer Science',
        ], $overrides);
    }
}
