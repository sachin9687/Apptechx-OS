<?php
/**
 * Features Section Component
 *
 * Displays a grid of features with optional icons.
 */
$title = htmlspecialchars($settings['title'] ?? 'Engineered for Performance');
$subtitle = htmlspecialchars($settings['subtitle'] ?? 'Unlock maximum output using built-in optimization tools.');
$items = $settings['items'] ?? [
    [
        'title' => 'Instant AI Generation',
        'desc' => 'Scaffold full layouts, forms, code modules, and copy using natural language prompts.',
        'icon' => 'sparkles'
    ],
    [
        'title' => 'Ultra-Fast CDN Loading',
        'desc' => 'Deploy static web pages close to your visitors with automated caching rules.',
        'icon' => 'bolt'
    ],
    [
        'title' => 'Granular SEO Controls',
        'desc' => 'Tune search engine indexing properties, Open Graph headers, and Schema structures.',
        'icon' => 'search'
    ]
];
?>

<section class="py-20 md:py-24 bg-slate-950 border-b border-slate-900" <?= $styleAttribute ?>>
    <div class="max-w-6xl mx-auto px-6">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4"><?= $title ?></h2>
            <p class="text-slate-400 font-normal leading-relaxed"><?= $subtitle ?></p>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($items as $item): ?>
                <div class="p-8 bg-slate-900 border border-slate-800 rounded-xl hover:border-slate-700/80 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-indigo-600/10 text-indigo-400 flex items-center justify-center mb-6 border border-indigo-500/20 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <?php if (($item['icon'] ?? '') === 'sparkles'): ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L11 3z"/></svg>
                        <?php elseif (($item['icon'] ?? '') === 'bolt'): ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <?php else: ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-3"><?= htmlspecialchars($item['title']) ?></h3>
                    <p class="text-sm text-slate-400 leading-relaxed"><?= htmlspecialchars($item['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Render additional custom components if any -->
        <?php if (!empty($components)): ?>
            <div class="mt-16 space-y-6">
                <?php foreach ($components as $component): ?>
                    <?php $themeEngine->renderComponent($component); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
