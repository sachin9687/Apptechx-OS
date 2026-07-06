<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Admin Dashboard Controller
 *
 * Manages the platform-level SaaS administration dashboard.
 * Uses mock statistics and statuses for UI design.
 */
class AdminDashboardController extends BaseController
{
    /**
     * Show the platform admin dashboard.
     */
    public function index(): void
    {
        // Mocking extensive platform metrics
        $metrics = [
            'mrr' => [
                'current' => 24850.00,
                'growth' => 14.2, // percentage MoM
            ],
            'tenants' => [
                'active' => 142,
                'trialing' => 28,
                'suspended' => 3,
            ],
            'ai_usage' => [
                'credits_spent' => 842900,
                'active_jobs' => 8,
                'queued_jobs' => 2,
            ],
            'infrastructure' => [
                'cpu_load' => 28, // percentage
                'ram_usage' => 4.2, // GB
                'db_status' => 'Healthy',
                'uptime' => 99.99,
            ]
        ];

        $planDistribution = [
            ['name' => 'Starter Plan', 'count' => 54, 'color' => '#6366f1'],
            ['name' => 'Professional Plan', 'count' => 73, 'color' => '#10b981'],
            ['name' => 'Enterprise Plan', 'count' => 15, 'color' => '#f59e0b'],
        ];

        $recentTenants = [
            [
                'name' => 'Quantum Tech',
                'slug' => 'quantum',
                'domain' => 'quantum.apptechx.com',
                'owner' => 'alice@quantum.io',
                'plan' => 'Professional',
                'status' => 'active',
                'created_at' => '2026-07-06 11:20'
            ],
            [
                'name' => 'Apex Designs',
                'slug' => 'apex',
                'domain' => 'apex.design',
                'owner' => 'steve@apex.design',
                'plan' => 'Enterprise',
                'status' => 'active',
                'created_at' => '2026-07-06 09:15'
            ],
            [
                'name' => 'Scribe AI',
                'slug' => 'scribe',
                'domain' => 'scribe.apptechx.com',
                'owner' => 'julie@scribe.ai',
                'plan' => 'Starter',
                'status' => 'trialing',
                'created_at' => '2026-07-05 17:40'
            ],
            [
                'name' => 'Nova Logistics',
                'slug' => 'nova',
                'domain' => 'nova.apptechx.com',
                'owner' => 'billing@novalog.com',
                'plan' => 'Professional',
                'status' => 'past_due',
                'created_at' => '2026-07-05 14:10'
            ],
            [
                'name' => 'Delta Builders',
                'slug' => 'delta',
                'domain' => 'delta.apptechx.com',
                'owner' => 'contact@deltabuild.com',
                'plan' => 'Starter',
                'status' => 'suspended',
                'created_at' => '2026-07-04 10:05'
            ]
        ];

        $systemLogs = [
            ['time' => '13:01:22', 'channel' => 'AI_BUILDER', 'level' => 'INFO', 'msg' => 'Generation complete for website_id=42 in 8.4s.'],
            ['time' => '13:00:45', 'channel' => 'BILLING', 'level' => 'INFO', 'msg' => 'Stripe webhook payment.succeeded processed for customer_id=cus_R8d9.'],
            ['time' => '12:59:10', 'channel' => 'DOMAINS', 'level' => 'INFO', 'msg' => 'SSL certificate provisioned successfully for apex.design.'],
            ['time' => '12:57:05', 'channel' => 'AI_BUILDER', 'level' => 'WARNING', 'msg' => 'Gemini API high response latency (4200ms) detected.'],
            ['time' => '12:55:00', 'channel' => 'SYSTEM', 'level' => 'INFO', 'msg' => 'Database cleanup: 14 stale sessions pruned.'],
        ];

        view('admin.dashboard', [
            'title' => 'Admin Panel — Apptechx Business OS',
            'metrics' => $metrics,
            'planDistribution' => $planDistribution,
            'recentTenants' => $recentTenants,
            'systemLogs' => $systemLogs,
        ]);
    }
}
