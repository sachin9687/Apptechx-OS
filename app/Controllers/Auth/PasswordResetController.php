<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AuthService;

/**
 * Password Reset Controller
 *
 * Manages issuing password reset tokens and updating passwords.
 */
class PasswordResetController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    /**
     * Show the form to request a password reset link.
     */
    public function showLinkRequestForm(): void
    {
        view('auth.password-reset', [
            'title' => 'Forgot Password — Apptechx Business OS',
            'flow' => 'request'
        ]);
    }

    /**
     * Send a reset link to the given user.
     */
    public function sendResetLinkEmail(): void
    {
        // CSRF verification
        $token = request('_token');
        if (!$token || $token !== session('_token')) {
            view('auth.password-reset', [
                'title' => 'Forgot Password — Apptechx Business OS',
                'flow' => 'request',
                'error' => 'CSRF token mismatch. Please try again.'
            ]);
            return;
        }

        $email = trim((string)request('email'));
        if (empty($email)) {
            view('auth.password-reset', [
                'title' => 'Forgot Password — Apptechx Business OS',
                'flow' => 'request',
                'error' => 'Email address is required.'
            ]);
            return;
        }

        $token = $this->auth->forgotPassword($email);

        if ($token) {
            // For testing and direct dev use, construct the link and show it
            $resetLink = '/password/reset?token=' . urlencode($token) . '&email=' . urlencode($email);
            
            view('auth.password-reset', [
                'title' => 'Reset Link Sent — Apptechx Business OS',
                'flow' => 'requested',
                'message' => 'Password reset link generated successfully.',
                'link' => $resetLink
            ]);
            return;
        }

        // Standard UX is to say link was sent even if email doesn't exist, to prevent enumeration.
        // We will show a success message but not provide a link.
        view('auth.password-reset', [
            'title' => 'Reset Link Sent — Apptechx Business OS',
            'flow' => 'requested',
            'message' => 'If the email matches an active account, a password reset link has been generated.'
        ]);
    }

    /**
     * Display the password reset form.
     */
    public function showResetForm(): void
    {
        $token = (string)request('token');
        $email = (string)request('email');

        view('auth.password-reset', [
            'title' => 'Reset Password — Apptechx Business OS',
            'flow' => 'reset',
            'token' => $token,
            'email' => $email
        ]);
    }

    /**
     * Reset the user's password.
     */
    public function reset(): void
    {
        // CSRF verification
        $token = request('_token');
        if (!$token || $token !== session('_token')) {
            view('auth.password-reset', [
                'title' => 'Reset Password — Apptechx Business OS',
                'flow' => 'reset',
                'error' => 'CSRF token mismatch. Please try again.',
                'token' => request('token'),
                'email' => request('email')
            ]);
            return;
        }

        $email = trim((string)request('email'));
        $token = (string)request('token');
        $password = (string)request('password');
        $passwordConfirm = (string)request('password_confirmation');

        if (empty($email) || empty($token) || empty($password)) {
            view('auth.password-reset', [
                'title' => 'Reset Password — Apptechx Business OS',
                'flow' => 'reset',
                'error' => 'All fields are required.',
                'token' => $token,
                'email' => $email
            ]);
            return;
        }

        if ($password !== $passwordConfirm) {
            view('auth.password-reset', [
                'title' => 'Reset Password — Apptechx Business OS',
                'flow' => 'reset',
                'error' => 'Passwords do not match.',
                'token' => $token,
                'email' => $email
            ]);
            return;
        }

        if ($this->auth->resetPassword($email, $token, $password)) {
            redirect('/login?reset=success');
        }

        view('auth.password-reset', [
            'title' => 'Reset Password — Apptechx Business OS',
            'flow' => 'reset',
            'error' => 'Invalid or expired reset token.',
            'token' => $token,
            'email' => $email
        ]);
    }
}
