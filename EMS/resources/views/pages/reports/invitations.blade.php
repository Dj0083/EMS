@extends('layouts.app')

{{-- @ DESCRIPTION      => invitations
 @ ENDPOINT         => InvitationController.php
 @ ACCESS           => all members in space section
 @ CREATED BY       => Harindu Ashen
 @ CREATED DATE     => 2024/06/27 --}}

@section('title')Invitations @endsection

@section('content')
<div class="invitation-page">
    <section class="invitation-card" aria-labelledby="invitation-title">
        <header class="invitation-header">
            <div class="invitation-brand">
                <span class="invitation-brand-icon" aria-hidden="true">
                    <i class="fas fa-paper-plane"></i>
                </span>
                <span class="invitation-brand-name">EVENT MANAGEMENT</span>
                <span class="invitation-eyebrow">MAKE IT A MOMENT</span>
            </div>

           
        </header>

        <div class="invitation-form-panel">
            <header class="form-heading">
                <p class="invitation-eyebrow">GET STARTED</p>
                <h2 id="invitation-title">Send an invitation</h2>
                <p>Fill in the details below to send a personal email.</p>
            </header>

            @if (session('success'))
                <div class="invitation-alert invitation-alert-success" role="status">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="invitation-alert invitation-alert-error" role="alert">
                    <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.invitations.send') }}" method="POST" class="invitation-form">
                @csrf

                <div class="invitation-field">
                    <label for="sender_email">
                        <i class="far fa-envelope" aria-hidden="true"></i>
                        Your email address
                    </label>
                    <input
                        type="email"
                        id="sender_email"
                        name="sender_email"
                        class="form-control @error('sender_email') is-invalid @enderror"
                        placeholder="you@example.com"
                        value="{{ old('sender_email') }}"
                        autocomplete="email"
                        required>
                    @error('sender_email')
                        <span class="invitation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="invitation-field">
                    <label for="receiver_email">
                        <i class="far fa-user" aria-hidden="true"></i>
                        Recipient's email address
                    </label>
                    <input
                        type="email"
                        id="receiver_email"
                        name="receiver_email"
                        class="form-control @error('receiver_email') is-invalid @enderror"
                        placeholder="guest@example.com"
                        value="{{ old('receiver_email') }}"
                        autocomplete="off"
                        required>
                    @error('receiver_email')
                        <span class="invitation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="invitation-field">
                    <label for="subject">
                        <i class="far fa-bookmark" aria-hidden="true"></i>
                        Email subject
                    </label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        class="form-control @error('subject') is-invalid @enderror"
                        placeholder="You're invited!"
                        value="{{ old('subject') }}"
                        required>
                    @error('subject')
                        <span class="invitation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="invitation-field">
                    <label for="message">
                        <i class="far fa-comment-alt" aria-hidden="true"></i>
                        Your message
                    </label>
                    <textarea
                        id="message"
                        name="message"
                        class="form-control invitation-message @error('message') is-invalid @enderror"
                        rows="3"
                        placeholder="Write a warm note to your guest..."
                        required>{{ old('message') }}</textarea>
                    @error('message')
                        <span class="invitation-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary invitation-submit">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    Send Invitation
                </button>
            </form>
        </div>
    </section>
</div>

<style>
    .invitation-page {
        width: min(914px, calc(100% - 32px));
        margin: 0 auto;
        padding: 48px 0 56px;
    }

    .invitation-card {
        position: relative;
        overflow: hidden;
        padding: 28px 54px 21px;
        border-radius: 26px;
        background:
            radial-gradient(ellipse at 100% 80%, rgba(32, 163, 158, .36), transparent 25%),
            linear-gradient(112deg, #123f68 0%, #075b7d 54%, #078b91 100%);
        box-shadow: 0 18px 45px rgba(18, 53, 91, .17);
    }

    .invitation-header {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr) minmax(0, 1.12fr);
        align-items: center;
        gap: 25px;
        min-height: 84px;
        margin-bottom: 20px;
        color: #fff;
    }

    .invitation-brand {
        display: grid;
        grid-template-columns: 44px 1fr;
        align-items: center;
        column-gap: 12px;
        justify-self: center;
        width: max-content;
    }

    .invitation-brand-icon {
        display: grid;
        width: 44px;
        height: 44px;
        grid-row: span 2;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 13px;
        background: rgba(255, 255, 255, .13);
        color: #fff;
        font-size: 17px;
    }

    .invitation-brand-name {
        color: rgba(255, 255, 255, .93);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .13em;
        text-align: center;
        white-space: nowrap;
    }

    .invitation-eyebrow {
        margin: 0 0 8px;
        color: #089ca0;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .14em;
    }

    .invitation-brand .invitation-eyebrow {
        align-self: start;
        margin: 7px 0 0;
        color: #22d0c8;
        text-align: center;
        white-space: nowrap;
    }

    .invitation-header h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(20px, 2.1vw, 27px);
        font-weight: 700;
        letter-spacing: -.04em;
        line-height: 1.25;
    }

    .invitation-description {
        margin: 0;
        padding-left: 24px;
        border-left: 1px solid rgba(30, 204, 198, .7);
        color: rgba(255, 255, 255, .8);
        font-size: 12px;
        line-height: 1.75;
    }

    .invitation-form-panel {
        position: relative;
        z-index: 1;
        padding: 22px 34px 25px;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 6px 20px rgba(8, 39, 61, .1);
    }

    .form-heading {
        margin-bottom: 18px;
    }

    .form-heading .invitation-eyebrow {
        margin-bottom: 5px;
    }

    .form-heading h2 {
        margin: 0;
        color: #12355b;
        font-size: 28px;
        font-weight: 700;
        letter-spacing: -.045em;
        line-height: 1.2;
    }

    .form-heading > p:last-child {
        margin: 7px 0 0;
        color: #718294;
        font-size: 13px;
    }

    .invitation-form {
        display: grid;
        gap: 11px;
    }

    .invitation-field label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 5px;
        color: #263d50;
        font-size: 12px;
        font-weight: 600;
    }

    .invitation-field label i {
        width: 15px;
        color: #597186;
        font-size: 13px;
        text-align: center;
    }

    .invitation-form .form-control {
        min-height: 34px;
        padding: 6px 12px;
        border-color: #e0e8ee;
        border-radius: 8px;
        background-color: #fcfdfe;
        color: #263d50;
        font-size: 13px;
    }

    .invitation-form .form-control::placeholder {
        color: #96a4b0;
    }

    .invitation-form .form-control:focus {
        border-color: #57a9b5;
        background-color: #fff;
        box-shadow: 0 0 0 .2rem rgba(23, 107, 135, .1);
    }

    .invitation-form .invitation-message {
        min-height: 60px;
        padding: 9px 12px;
        resize: vertical;
        line-height: 1.5;
    }

    .invitation-field-error {
        display: block;
        margin: 5px 0 0 25px;
        color: #bd4049;
        font-size: 12px;
    }

    .invitation-submit {
        min-height: 37px;
        margin-top: 2px;
        padding: 8px 16px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(100deg, #0da3a7, #138e9c);
        font-size: 13px;
    }

    .invitation-submit:hover {
        background: linear-gradient(100deg, #087e8c, #087c88);
    }

    .invitation-alert {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: -5px 0 14px;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.5;
    }

    .invitation-alert-success {
        border-color: #c9e8dc;
        color: #23684e;
        background: #effaf5;
    }

    .invitation-alert-error {
        border-color: #f0d2d3;
        color: #9c3e45;
        background: #fff5f5;
    }

    @media (max-width: 767.98px) {
        .invitation-page {
            width: min(560px, calc(100% - 28px));
            padding: 24px 0 40px;
        }

        .invitation-card {
            padding: 23px 20px 18px;
            border-radius: 20px;
        }

        .invitation-header {
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .invitation-brand {
            grid-column: 1 / -1;
        }

        .invitation-header h1 {
            font-size: 23px;
        }

        .invitation-description {
            padding-left: 14px;
            font-size: 11px;
        }

        .invitation-form-panel {
            padding: 23px 22px;
            border-radius: 16px;
        }
    }

    @media (max-width: 420px) {
        .invitation-header {
            grid-template-columns: 1fr;
            gap: 12px;
            padding: 3px 4px;
        }

        .invitation-brand {
            grid-column: auto;
        }

        .invitation-description {
            padding: 0;
            border: 0;
        }

        .desktop-break {
            display: none;
        }

        .invitation-form-panel {
            padding: 21px 17px;
        }

        .form-heading h2 {
            font-size: 25px;
        }
    }
</style>
@endsection
