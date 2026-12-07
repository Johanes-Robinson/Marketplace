<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthEmailLogTest extends TestCase
{
    use RefreshDatabase;

    private string $logPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->logPath = storage_path('framework/testing/auth-email.log');
        File::ensureDirectoryExists(dirname($this->logPath));
        File::delete($this->logPath);
        Log::forgetChannel('auth-email-test');
        Mail::purge('log');

        config([
            'mail.default' => 'log',
            'mail.mailers.log.channel' => 'auth-email-test',
            'logging.channels.auth-email-test' => [
                'driver' => 'single',
                'path' => $this->logPath,
                'level' => 'debug',
                'replace_placeholders' => false,
            ],
        ]);
    }

    protected function tearDown(): void
    {
        Log::forgetChannel('auth-email-test');
        Mail::purge('log');
        File::delete($this->logPath);

        parent::tearDown();
    }

    public function test_password_reset_email_and_link_are_written_to_log(): void
    {
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $mailLog = File::get($this->logPath);

        $this->assertStringContainsString('To: '.$user->email, $mailLog);
        $this->assertStringContainsString('Subject: Reset Kata Sandi - Binusian Market', $mailLog);
        $this->assertStringContainsString('/reset-password/', $mailLog);
    }

    public function test_email_verification_link_is_written_to_log(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post('/email/verification-notification')
            ->assertSessionHas('status', 'verification-link-sent');

        $mailLog = File::get($this->logPath);

        $this->assertStringContainsString('To: '.$user->email, $mailLog);
        $this->assertStringContainsString('Subject: Verifikasi Email - Binusian Market', $mailLog);
        $this->assertStringContainsString('/verify-email/'.$user->getKey().'/', $mailLog);
    }
}
