<?php
ob_start();
?>

<!-- Statistics Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card: MRR -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex flex-col justify-between">
        <div class="flex items-center justify-between text-slate-400 mb-2">
            <span class="text-xs font-semibold uppercase tracking-wider">Monthly Recurring Revenue</span>
            <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <div class="text-3xl font-bold tracking-tight text-white">$<?= number_format($metrics['mrr']['current'], 2) ?></div>
            <div class="flex items-center gap-1 mt-1 text-xs text-emerald-400 font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7 7 7M12 3v18"/></svg>
                +<?= $metrics['mrr']['growth'] ?>% MoM
            </div>
        </div>
    </div>

    <!-- Card: Active Workspaces -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex flex-col justify-between">
        <div class="flex items-center justify-between text-slate-400 mb-2">
            <span class="text-xs font-semibold uppercase tracking-wider">Active Workspaces</span>
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <div>
            <div class="text-3xl font-bold tracking-tight text-white"><?= $metrics['tenants']['active'] ?></div>
            <div class="mt-1 text-xs text-slate-400">
                <span class="text-brand-400 font-medium"><?= $metrics['tenants']['trialing'] ?></span> trialing &middot; 
                <span class="text-rose-400 font-medium"><?= $metrics['tenants']['suspended'] ?></span> suspended
            </div>
        </div>
    </div>

    <!-- Card: AI Credit Balance -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex flex-col justify-between">
        <div class="flex items-center justify-between text-slate-400 mb-2">
            <span class="text-xs font-semibold uppercase tracking-wider">AI Words / Credits Spent</span>
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
        </div>
        <div>
            <div class="text-3xl font-bold tracking-tight text-white"><?= number_format($metrics['ai_usage']['credits_spent']) ?></div>
            <div class="w-full bg-slate-800 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-amber-500 h-1.5 rounded-full" style="width: 68%"></div>
            </div>
            <div class="flex justify-between text-[10px] text-slate-500 mt-1">
                <span>Usage: 68%</span>
                <span>Limit: 1.2M</span>
            </div>
        </div>
    </div>

    <!-- Card: Core Health -->
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex flex-col justify-between">
        <div class="flex items-center justify-between text-slate-400 mb-2">
            <span class="text-xs font-semibold uppercase tracking-wider">System Infrastructure</span>
            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
        </div>
        <div>
            <div class="text-3xl font-bold tracking-tight text-white"><?= $metrics['infrastructure']['cpu_load'] ?>% <span class="text-sm font-normal text-slate-400">CPU</span></div>
            <div class="mt-1 text-xs text-slate-400 flex items-center justify-between">
                <span>RAM: <?= $metrics['infrastructure']['ram_usage'] ?> GB</span>
                <span class="text-emerald-400 font-medium"><?= $metrics['infrastructure']['db_status'] ?></span>
            </div>
        </div>
    </div>

</div>

<!-- Content Split Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

    <!-- Recent Signups Table (2 cols width) -->
    <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-slate-800 flex justify-between items-center">
            <h3 class="font-semibold text-slate-100">Recent Workspace Registrations</h3>
            <button class="text-xs font-medium text-brand-500 hover:text-brand-400">View All</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs font-semibold text-slate-400 bg-slate-950/50 border-b border-slate-800">
                        <th class="p-4">Workspace / Slug</th>
                        <th class="p-4">Owner</th>
                        <th class="p-4">Plan</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-sm">
                    <?php foreach ($recentTenants as $tenant): ?>
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="p-4">
                                <div class="font-medium text-slate-100"><?= htmlspecialchars($tenant['name']) ?></div>
                                <div class="text-xs text-slate-500"><?= htmlspecialchars($tenant['domain']) ?></div>
                            </td>
                            <td class="p-4 text-slate-300"><?= htmlspecialchars($tenant['owner']) ?></td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 text-xs font-medium border rounded-full
                                    <?= $tenant['plan'] === 'Enterprise' ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : 
                                       ($tenant['plan'] === 'Professional' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 
                                        'bg-brand-500/10 text-brand-400 border-brand-500/20') ?>">
                                    <?= $tenant['plan'] ?>
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full
                                        <?= $tenant['status'] === 'active' ? 'bg-emerald-500' : 
                                           ($tenant['status'] === 'trialing' ? 'bg-brand-500' : 
                                            ($tenant['status'] === 'past_due' ? 'bg-amber-500' : 'bg-slate-500')) ?>">
                                    </span>
                                    <span class="capitalize text-slate-300"><?= str_replace('_', ' ', $tenant['status']) ?></span>
                                </span>
                            </td>
                            <td class="p-4 text-right text-slate-400 text-xs"><?= $tenant['created_at'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column: Distribution & Job Status -->
    <div class="space-y-6">
        
        <!-- Plan Distribution -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <h3 class="font-semibold text-slate-100 mb-4">Subscription Plan Mix</h3>
            <div class="space-y-4">
                <?php foreach ($planDistribution as $plan): ?>
                    <div>
                        <div class="flex justify-between text-xs font-medium mb-1">
                            <span class="text-slate-300"><?= $plan['name'] ?></span>
                            <span class="text-slate-100"><?= $plan['count'] ?> workspaces</span>
                        </div>
                        <div class="w-full bg-slate-800 rounded-full h-2">
                            <div class="h-2 rounded-full" style="background-color: <?= $plan['color'] ?>; width: <?= ($plan['count'] / 142) * 100 ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- AI Builder Task Runner -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <h3 class="font-semibold text-slate-100 mb-4">AI Builder Task Runner</h3>
            <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-500 animate-ping"></span>
                    <span class="text-sm font-medium text-slate-200">Active Jobs: <?= $metrics['ai_usage']['active_jobs'] ?></span>
                </div>
                <span class="text-xs text-slate-500">Queued: <?= $metrics['ai_usage']['queued_jobs'] ?></span>
            </div>
            
            <div class="space-y-3">
                <!-- Mock job 1 -->
                <div class="p-3 bg-slate-950/40 rounded-lg border border-slate-800/80 flex items-center justify-between text-xs">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-medium text-slate-300">quantum.apptechx.com</span>
                        <span class="text-[10px] text-slate-500">job_type: generate_website</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-500/10 text-brand-400 font-semibold uppercase tracking-wider text-[9px] border border-brand-500/20">
                        84%
                    </span>
                </div>

                <!-- Mock job 2 -->
                <div class="p-3 bg-slate-950/40 rounded-lg border border-slate-800/80 flex items-center justify-between text-xs">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-medium text-slate-300">scribe.apptechx.com</span>
                        <span class="text-[10px] text-slate-500">job_type: seo_optimize</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 font-semibold uppercase tracking-wider text-[9px] border border-emerald-500/20">
                        Running
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- System Audit Logs Terminal -->
<div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
    <div class="p-6 border-b border-slate-800 flex justify-between items-center bg-slate-900">
        <div class="flex items-center gap-3">
            <div class="flex gap-1.5">
                <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
            </div>
            <h3 class="font-semibold text-slate-100 text-sm">System Logs (Console Tail)</h3>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-mono">Uptime: <?= $metrics['infrastructure']['uptime'] ?>%</span>
        </div>
    </div>
    <div class="p-6 bg-slate-950/90 font-mono text-xs text-slate-300 leading-relaxed overflow-x-auto space-y-2 max-h-72">
        <?php foreach ($systemLogs as $log): ?>
            <div class="flex gap-4">
                <span class="text-slate-500 shrink-0"><?= $log['time'] ?></span>
                <span class="px-1.5 py-0.2 rounded font-bold uppercase shrink-0 text-[10px]
                    <?= $log['level'] === 'WARNING' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' : 'bg-slate-800 text-slate-400' ?>">
                    <?= $log['level'] ?>
                </span>
                <span class="text-brand-400 shrink-0">[<?= $log['channel'] ?>]</span>
                <span class="text-slate-200"><?= htmlspecialchars($log['msg']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
