<?php declare(strict_types=1);
namespace App\Controllers\Tenant;
use App\Controllers\BaseController;
/** Tenant-scoped Dashboard Controller — placeholder */
class DashboardController extends BaseController
{
    /**
     * Show the tenant dashboard.
     */
    public function index(): void
    {
        $auth = new \App\Services\AuthService();
        $user = $auth->user();

        view('dashboard.index', [
            'title' => 'Dashboard — Apptechx Business OS',
            'user' => $user
        ]);
    }
}
