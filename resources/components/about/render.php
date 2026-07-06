<?php
/**
 * Universal Component System - About Section Render
 */
$badge = htmlspecialchars($settings['badge_text'] ?? 'About Us');
$title = htmlspecialchars($settings['title'] ?? 'We power teams to build faster');
$desc = htmlspecialchars($settings['description'] ?? '');
$points = $settings['points'] ?? [];
$showVisual = (bool)($settings['show_visual'] ?? true);

$theme = new \App\Engine\ThemeEngine();
$resp = $theme->compileSectionStyles($section);
$visibilityClass = $theme->compileVisibilityClass($settings);
$fontSizeClass = $theme->compileFontSizeClass($settings);
?>
<?= $resp['css'] ?>
<section id="<?= $resp['id'] ?>" class="relative bg-slate-900 border-b border-slate-950 overflow-hidden <?= $visibilityClass ?>" <?= $resp['styles'] ?>>
    <div class="max-w-6xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left: Visual Card Grid Mockup -->
            <?php if ($showVisual): ?>
                <div class="lg:col-span-5 order-last lg:order-first">
                    <div class="relative">
                        <!-- Background glow decoration -->
                        <div class="absolute -inset-1 bg-gradient-to-r from-brand-500 to-indigo-600 rounded-xl blur-lg opacity-25"></div>
                        
                        <!-- Core Card Mockups -->
                        <div class="relative bg-slate-950/80 border border-slate-800 rounded-xl p-6 shadow-xl space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-lg bg-brand-500/10 border border-brand-500/25 flex items-center justify-center text-brand-400 font-bold">
                                    99%
                                </span>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-200">Uptime Reliability Guarantee</h4>
                                    <p class="text-[10px] text-slate-500">Continuous workspace sync deployment</p>
                                </div>
                            </div>
                            <div class="h-px bg-slate-900"></div>
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-lg bg-emerald-500/10 border border-emerald-500/25 flex items-center justify-center text-emerald-400 font-bold">
                                    10x
                                </span>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-200">Faster Development Speed</h4>
                                    <p class="text-[10px] text-slate-500">Instant database schema and UI renders</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Right: Content -->
            <div class="<?= $showVisual ? 'lg:col-span-7' : 'lg:col-span-12' ?> flex flex-col items-center lg:items-start text-center lg:text-left">
                <!-- Badge -->
                <span data-editable="badge_text" class="inline-flex items-center px-3 py-1 bg-slate-950 border border-slate-800 text-slate-400 rounded-full text-[11px] font-semibold uppercase tracking-wider mb-6 outline-none focus:ring-2 focus:ring-indigo-500">
                    <?= $badge ?>
                </span>

                <!-- Title -->
                <h2 data-editable="title" class="font-extrabold text-white mb-6 leading-tight outline-none focus:ring-2 focus:ring-indigo-500 rounded <?= $fontSizeClass ?>">
                    <?= $title ?>
                </h2>

                <!-- Description -->
                <p data-editable="description" class="text-sm sm:text-base text-slate-400 leading-relaxed mb-8 outline-none focus:ring-2 focus:ring-indigo-500 rounded">
                    <?= $desc ?>
                </p>

                <!-- Bullet Points Checklist -->
                <?php if (!empty($points)): ?>
                    <ul class="space-y-3.5 w-full">
                        <?php foreach ($points as $point): ?>
                            <li class="flex items-center gap-3 justify-center lg:justify-start text-xs text-slate-300 font-medium">
                                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span><?= htmlspecialchars($point) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <!-- Nested Sections (JSON-driven recursive rendering) -->
                <?php if (!empty($section['sections'])): ?>
                    <div class="mt-8 pt-8 border-t border-slate-800/60 w-full text-left">
                        <?php $engine->render($section['sections']); ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
