<?php

namespace Tests\Feature;

use App\Mail\InvitationMail;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class InvitationEmailTest extends TestCase
{
    public function test_invitation_form_sends_the_personalized_email(): void
    {
        config([
            'mail.from.address' => 'mailer@example.com',
            'mail.from.name' => 'Event Management',
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.gmail.com',
            'mail.mailers.smtp.username' => 'mailer@example.com',
            'mail.mailers.smtp.password' => 'test-app-password',
        ]);
        Mail::fake();

        $response = $this->post(route('admin.invitations.send'), [
            'sender_email' => 'organizer@example.com',
            'receiver_email' => 'guest@example.com',
            'subject' => 'Join our event',
            'message' => 'We would love to see you there.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Invitation email sent successfully!');

        Mail::assertSent(InvitationMail::class, function (InvitationMail $mail): bool {
            return $mail->hasTo('guest@example.com')
                && $mail->data['subject'] === 'Join our event'
                && $mail->content()->view === 'emails.invitation'
                && $mail->envelope()->subject === 'Join our event'
                && $mail->envelope()->replyTo[0]->address === 'organizer@example.com';
        });
    }

    public function test_gmail_sending_requires_smtp_credentials(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.gmail.com',
            'mail.mailers.smtp.username' => null,
            'mail.mailers.smtp.password' => null,
        ]);
        Mail::fake();

        $response = $this->post(route('admin.invitations.send'), [
            'sender_email' => 'organizer@example.com',
            'receiver_email' => 'guest@example.com',
            'subject' => 'Join our event',
            'message' => 'We would love to see you there.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Gmail SMTP is not configured. Set MAIL_USERNAME and MAIL_PASSWORD to your Gmail address and Google App Password in .env, then run php artisan config:clear.');
        Mail::assertNothingSent();
    }

    public function test_gmail_authentication_failure_has_a_specific_message(): void
    {
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.gmail.com',
            'mail.mailers.smtp.username' => 'mailer@example.com',
            'mail.mailers.smtp.password' => 'test-app-password',
        ]);
        Mail::shouldReceive('to')
            ->once()
            ->with('guest@example.com')
            ->andThrow(new RuntimeException('534-5.7.9 Application-specific password required.', 535));

        $response = $this->post(route('admin.invitations.send'), [
            'sender_email' => 'organizer@example.com',
            'receiver_email' => 'guest@example.com',
            'subject' => 'Join our event',
            'message' => 'We would love to see you there.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Gmail rejected the SMTP login. Verify MAIL_USERNAME and use a current Google App Password for MAIL_PASSWORD.');
    }

    public function test_invitation_template_renders_message_content(): void
    {
        $html = view('emails.invitation', [
            'data' => [
                'sender_email' => 'organizer@example.com',
                'subject' => 'Join our event',
                'message' => "Welcome!\nWe hope to see you.",
            ],
        ])->render();

        $this->assertStringContainsString('Join our event', $html);
        $this->assertStringContainsString('We hope to see you.', $html);
        $this->assertStringContainsString('organizer@example.com', $html);
    }
}
