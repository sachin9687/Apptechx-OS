<?php
/**
 * About Section Component
 *
 * Displays a split-column informational about-us block.
 */
$badgeText = htmlspecialchars($settings['badge_text'] ?? 'About Our Platform');
$title = htmlspecialchars($settings['title'] ?? 'We power teams to build faster');
$description = htmlspecialchars($settings['description'] ?? 'Our mission is to democratise website layout engineering by combining robust components with real-time AI capabilities.');
$points = $settings['points'] ?? [
    'Modular layout orchestration blocks',
    'Real-time content rewriting helpers',
    'Integrated SEO meta generators'
];
$showVisual = (bool)($settings['show_visual'] ?? true);
?>

<section class="py-20 md:py-24 bg-slate-900 border-b border-slate-800" <?= $styleAttribute ?>>
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Content Left Column -->
            <div class="lg:col-span-6 flex flex-col items-start text-left">
                <?php if (!empty($badgeText)): ?>
                    <span data-editable="badge_text" class="inline-flex px-3 py-1 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded-full text-xs font-semibold uppercase tracking-wider mb-6 outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                        <?= $badgeText ?>
                    </span>
                <?php endif; ?>

                <h2 data-editable="title" class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-6 leading-tight outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                    <?= $title ?>
                </h2>

                <p data-editable="description" class="text-slate-400 text-sm md:text-base leading-relaxed mb-8 outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                    <?= $description ?>
                </p>

                <!-- Checkpoints list -->
                <ul class="space-y-4">
                    <?php foreach ($points as $point): ?>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-sm font-medium text-slate-300"><?= htmlspecialchars($point) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Visual Right Column -->
            <?php if ($showVisual): ?>
                <div class="lg:col-span-6 w-full flex justify-center">
                    <div class="relative w-full max-w-md">
                        <!-- Background glow effect -->
                        <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-500 opacity-20 blur-xl"></div>
                        
                        <!-- Premium image mockup panel -->
                        <div class="relative bg-slate-950 border border-slate-800 rounded-2xl p-8 overflow-hidden">
                            <div class="flex items-center gap-2 mb-6">
                                <div class="w-3 h-3 rounded-full bg-indigo-500"></div>
                                <span class="text-xs font-semibold text-indigo-400 uppercase tracking-wider">Workspace Analytics</span>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Card Item 1 -->
                                <div class="p-4 bg-slate-900 border border-slate-800 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-indigo-600/20 flex items-center justify-center text-indigo-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                        </div>
                                        <div>
                                            <div class="text-[10px] text-slate-500 font-semibold uppercase">Organic Growth</div>
                                            <div class="text-sm font-bold text-white">+48%</div>
                                        </div>
                                    </div>
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-semibold">Active</span>
                                </div>

                                <!-- Card Item 2 -->
                                <div class="p-4 bg-slate-900 border border-slate-800 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-emerald-600/20 flex items-center justify-center text-emerald-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div>
                                            <div class="text-[10px] text-slate-500 font-semibold uppercase">Conversion Rate</div>
                                            <div class="text-sm font-bold text-white">4.2%</div>
                                        </div>
                                    </div>
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-semibold">Uptime</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
