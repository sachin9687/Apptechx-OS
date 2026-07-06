<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AuthService;

/**
 * Login Controller
 *
 * Manages displaying the login form, validating login post request, and logging out.
 */
class LoginController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    /**
     * Show the login form.
     */
    public function showLoginForm(): void
    {
        if ($this->auth->check()) {
            redirect('/dashboard');
        }

        view('auth.login', [
            'title' => 'Login — Apptechx Business OS'
        ]);
    }

    /**
     * Handle authentication post request.
     */
    public function login(): void
    {
        // CSRF verification
        $token = request('_token');
        if (!$token || $token !== session('_token')) {
            view('auth.login', [
                'title' => 'Login — Apptechx Business OS',
                'error' => 'CSRF token mismatch. Please try again.'
            ]);
            return;
        }

        $email = trim((string)request('email'));
        $password = (string)request('password');

        if (empty($email) || empty($password)) {
            view('auth.login', [
                'title' => 'Login — Apptechx Business OS',
                'error' => 'Please provide both email and password.',
                'email' => $email
            ]);
            return;
        }

        if ($this->auth->login($email, $password)) {
            // Regenerate session token
            session('_token', bin2hex(random_bytes(32)));
            redirect('/dashboard');
        }

        view('auth.login', [
            'title' => 'Login — Apptechx Business OS',
            'error' => 'Invalid email or password.',
            'email' => $email
        ]);
    }

    /**
     * Log the user out of the application.
     */
    public function logout(): void
    {
        $this->auth->logout();
        redirect('/login');
    }
}
