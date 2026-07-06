<?php

declare(strict_types=1);

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AuthService;
use Exception;

/**
 * Register Controller
 *
 * Handles signup requests for new platform tenants and owner accounts.
 */
class RegisterController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): void
    {
        if ($this->auth->check()) {
            redirect('/dashboard');
        }

        view('auth.register', [
            'title' => 'Create Account — Apptechx Business OS'
        ]);
    }

    /**
     * Handle tenant signup post request.
     */
    public function register(): void
    {
        // CSRF verification
        $token = request('_token');
        if (!$token || $token !== session('_token')) {
            view('auth.register', [
                'title' => 'Create Account — Apptechx Business OS',
                'error' => 'CSRF token mismatch. Please try again.'
            ]);
            return;
        }

        $tenantName = trim((string)request('tenant_name'));
        $tenantSlug = trim(strtolower((string)request('tenant_slug')));
        $name = trim((string)request('name'));
        $email = trim((string)request('email'));
        $password = (string)request('password');

        // Validation helper checks
        if (empty($tenantName) || empty($tenantSlug) || empty($name) || empty($email) || empty($password)) {
            view('auth.register', [
                'title' => 'Create Account — Apptechx Business OS',
                'error' => 'All fields are required.',
                'inputs' => [
                    'tenant_name' => $tenantName,
                    'tenant_slug' => $tenantSlug,
                    'name' => $name,
                    'email' => $email,
                ]
            ]);
            return;
        }

        // Validate slug formatting (alphanumeric and dashes only)
        if (!preg_match('/^[a-z0-9\-]+$/', $tenantSlug)) {
            view('auth.register', [
                'title' => 'Create Account — Apptechx Business OS',
                'error' => 'Workspace URL slug can only contain letters, numbers, and dashes.',
                'inputs' => [
                    'tenant_name' => $tenantName,
                    'tenant_slug' => $tenantSlug,
                    'name' => $name,
                    'email' => $email,
                ]
            ]);
            return;
        }

        try {
            $this->auth->signup([
                'tenant_name' => $tenantName,
                'tenant_slug' => $tenantSlug,
                'name' => $name,
                'email' => $email,
                'password' => $password
            ]);

            // Signup logins automatically, redirect to dashboard
            redirect('/dashboard');
        } catch (Exception $e) {
            view('auth.register', [
                'title' => 'Create Account — Apptechx Business OS',
                'error' => $e->getMessage(),
                'inputs' => [
                    'tenant_name' => $tenantName,
                    'tenant_slug' => $tenantSlug,
                    'name' => $name,
                    'email' => $email,
                ]
            ]);
        }
    }
}
