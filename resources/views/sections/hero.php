<?php
/**
 * Premium Hero Section Component
 *
 * JSON-based rendering of blocks using Tailwind CSS.
 * No inline styles used.
 */
$blocks = $settings['blocks'] ?? [
    ['type' => 'badge', 'text' => 'Introducing Apptechx OS'],
    ['type' => 'headline', 'text' => 'Build Websites Instantly with AI'],
    ['type' => 'subheadline', 'text' => 'Generate premium pages, forms, and custom sections using natural language prompts.'],
    [
        'type' => 'buttons',
        'primary' => ['text' => 'Start Building', 'url' => '#'],
        'secondary' => ['text' => 'Watch Demo', 'url' => '#']
    ]
];
$showVisual = (bool)($settings['show_visual'] ?? true);
?>

<section class="relative bg-slate-950 border-b border-slate-900 overflow-hidden py-16 md:py-28 lg:py-32">
    <!-- Gradient background highlights -->
    <div class="absolute top-0 left-1/4 -translate-x-1/2 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 translate-x-1/2 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Column: Content (JSON Blocks Render) -->
            <div class="lg:col-span-7 flex flex-col items-center lg:items-start text-center lg:text-left">
                
                <?php foreach ($blocks as $block): ?>
                    <?php switch ($block['type'] ?? ''):
                        case 'badge': ?>
                            <?php if (!empty($block['text'])): ?>
                                <span data-editable="badge_text" class="inline-flex items-center gap-1.5 px-3 py-1 bg-brand-500/10 text-brand-400 border border-brand-500/20 rounded-full text-xs font-semibold uppercase tracking-wider mb-6 outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                                    <?= htmlspecialchars($block['text']) ?>
                                </span>
                            <?php endif; ?>
                            <?php break; ?>

                        <?php case 'headline': ?>
                            <?php if (!empty($block['text'])): ?>
                                <h1 data-editable="headline" class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-white mb-6 leading-tight outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                                    <?= htmlspecialchars($block['text']) ?>
                                </h1>
                            <?php endif; ?>
                            <?php break; ?>

                        <?php case 'subheadline': ?>
                            <?php if (!empty($block['text'])): ?>
                                <p data-editable="subheadline" class="text-base sm:text-lg md:text-xl text-slate-400 max-w-2xl mb-8 leading-relaxed font-normal outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                                    <?= htmlspecialchars($block['text']) ?>
                                </p>
                            <?php endif; ?>
                            <?php break; ?>

                        <?php case 'buttons': ?>
                            <div class="flex flex-wrap gap-4 justify-center lg:justify-start items-center w-full sm:w-auto">
                                <?php if (!empty($block['primary']['text'])): ?>
                                    <a data-editable="primary_button_text" href="<?= htmlspecialchars($block['primary']['url'] ?? '#') ?>" class="w-full sm:w-auto text-center px-6 py-3 rounded-lg text-sm font-semibold bg-brand-500 text-white hover:bg-brand-600 transition-colors shadow-lg shadow-brand-500/25">
                                        <?= htmlspecialchars($block['primary']['text']) ?>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty($block['secondary']['text'])): ?>
                                    <a data-editable="secondary_button_text" href="<?= htmlspecialchars($block['secondary']['url'] ?? '#') ?>" class="w-full sm:w-auto text-center px-6 py-3 rounded-lg text-sm font-semibold bg-slate-900 text-slate-300 hover:bg-slate-800 transition-colors border border-slate-800">
                                        <?= htmlspecialchars($block['secondary']['text']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php break; ?>
                    <?php endswitch; ?>
                <?php endforeach; ?>

                <!-- Trusted by labels -->
                <div class="mt-10 pt-8 border-t border-slate-900/60 w-full">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-4">Trusted by developers at</p>
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-3 text-sm font-bold text-slate-600">
                        <span class="hover:text-slate-400 transition-colors">STRIPE</span>
                        <span class="hover:text-slate-400 transition-colors">VERCEL</span>
                        <span class="hover:text-slate-400 transition-colors">SUPABASE</span>
                    </div>
                </div>

            </div>

            <!-- Right Column: Visual Dashboard Mockup (Desktop only or stacked below on mobile) -->
            <?php if ($showVisual): ?>
                <div class="lg:col-span-5 w-full flex justify-center">
                    <div class="w-full max-w-md lg:max-w-none bg-slate-900/60 border border-slate-800/80 rounded-xl overflow-hidden shadow-2xl backdrop-blur-xl">
                        <!-- Browser Header bar -->
                        <div class="bg-slate-950/40 h-10 px-4 flex items-center justify-between border-b border-slate-800/80">
                            <div class="flex gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500/70"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500/70"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/70"></span>
                            </div>
                            <div class="w-36 h-4 bg-slate-950/60 rounded-full border border-slate-900 flex items-center justify-center text-[9px] text-slate-600 font-mono">
                                apptechx.com/editor
                            </div>
                            <div class="w-4"></div>
                        </div>

                        <!-- Browser Mockup Canvas Content -->
                        <div class="p-6 space-y-4">
                            <!-- Visual Block 1 (Dashboard Card) -->
                            <div class="p-4 bg-slate-950/30 border border-slate-800 rounded-lg">
                                <div class="h-2 w-20 bg-slate-700 rounded mb-2"></div>
                                <div class="h-6 w-32 bg-slate-500 rounded"></div>
                            </div>
                            
                            <!-- Visual Block 2 (Layout editor mockup) -->
                            <div class="grid grid-cols-3 gap-3">
                                <div class="p-3 bg-slate-950/30 border border-slate-800 rounded-lg flex flex-col items-center">
                                    <div class="w-5 h-5 rounded bg-brand-500/20 mb-2"></div>
                                    <div class="h-1.5 w-10 bg-slate-700 rounded"></div>
                                </div>
                                <div class="p-3 bg-slate-950/30 border border-slate-800 rounded-lg flex flex-col items-center">
                                    <div class="w-5 h-5 rounded bg-emerald-500/20 mb-2"></div>
                                    <div class="h-1.5 w-10 bg-slate-700 rounded"></div>
                                </div>
                                <div class="p-3 bg-slate-950/30 border border-slate-800 rounded-lg flex flex-col items-center">
                                    <div class="w-5 h-5 rounded bg-amber-500/20 mb-2"></div>
                                    <div class="h-1.5 w-10 bg-slate-700 rounded"></div>
                                </div>
                            </div>

                            <!-- Live code line simulation -->
                            <div class="p-4 bg-slate-950/70 rounded-lg border border-slate-800/80 font-mono text-[9px] text-slate-400 space-y-1.5">
                                <div class="flex gap-2"><span class="text-brand-400">&lt;section</span> <span class="text-emerald-400">class=</span><span class="text-amber-400">"hero"</span><span class="text-brand-400">&gt;</span></div>
                                <div class="flex gap-2 pl-3"><span class="text-brand-400">&lt;h1&gt;</span><span>Build Instantly</span><span class="text-brand-400">&lt;/h1&gt;</span></div>
                                <div class="flex gap-2"><span class="text-brand-400">&lt;/section&gt;</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
