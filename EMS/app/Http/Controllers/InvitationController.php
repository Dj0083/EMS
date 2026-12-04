<?php

// @ DESCRIPTION      => reports
// @ ENDPOINT         => invitations.blade.php
// @ ACCESS           => all members in space section
// @ CREATED BY       => Harindu Ashen
// @ CREATED DATE     => 2024/06/27 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\InvitationMail;
use Throwable;

class InvitationController extends Controller
{
    public function invitation()
    {
        return view('pages.reports.invitations');
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'sender_email'   => 'required|email',
            'receiver_email' => 'required|email',
            'subject'        => 'required|string',
            'message'        => 'required|string',
        ]);

        if (
            config('mail.default') === 'smtp'
            && strtolower((string) config('mail.mailers.smtp.host')) === 'smtp.gmail.com'
            && (
                blank(config('mail.mailers.smtp.username'))
                || blank(config('mail.mailers.smtp.password'))
            )
        ) {
            return back()->withInput()->with(
                'error',
                'Gmail SMTP is not configured. Set MAIL_USERNAME and MAIL_PASSWORD to your Gmail address and Google App Password in .env, then run php artisan config:clear.'
            );
        }

        try {
            Mail::to($request->receiver_email)->send(new InvitationMail([
                'sender_email' => $request->sender_email,
                'receiver_email' => $request->receiver_email,
                'subject' => $request->subject,
                'message' => $request->message,
            ]));

            return back()->with('success', 'Invitation email sent successfully!');
        } catch (Throwable $e) {
            Log::error('Invitation email could not be sent.', [
                'exception' => $e,
            ]);

            $errorMessage = 'Email could not be sent. Check the SMTP settings in your environment configuration.';
            $isGmailAuthenticationFailure = strtolower((string) config('mail.mailers.smtp.host')) === 'smtp.gmail.com'
                && (
                    in_array((string) $e->getCode(), ['534', '535'], true)
                    || str_contains($e->getMessage(), '534-5.7.9')
                );

            if ($isGmailAuthenticationFailure) {
                $errorMessage = 'Gmail rejected the SMTP login. Verify MAIL_USERNAME and use a current Google App Password for MAIL_PASSWORD.';
            }

            return back()->withInput()->with('error', $errorMessage);
        }
    }
}
