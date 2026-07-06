<?php
/**
 * Gallery Section Component
 *
 * Displays a responsive grid of portfolio items or product mockups.
 */
$title = htmlspecialchars($settings['title'] ?? 'Designed with Apptechx OS');
$subtitle = htmlspecialchars($settings['subtitle'] ?? 'Browse stunning projects built by our tenants using AI layout blocks.');
$items = $settings['items'] ?? [
    ['title' => 'Quantum Landing Page', 'tag' => 'Landing Page', 'color' => 'bg-indigo-600/30'],
    ['title' => 'Nova Logistics Portal', 'tag' => 'SaaS Dashboard', 'color' => 'bg-emerald-600/30'],
    ['title' => 'Scribe Writing Space', 'tag' => 'Blog Platform', 'color' => 'bg-amber-600/30'],
    ['title' => 'Apex Design Studio', 'tag' => 'Portfolio Site', 'color' => 'bg-rose-600/30'],
];
?>

<section class="py-20 md:py-24 bg-slate-900 border-b border-slate-800" <?= $styleAttribute ?>>
    <div class="max-w-6xl mx-auto px-6">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4"><?= $title ?></h2>
            <p class="text-slate-400 font-normal leading-relaxed"><?= $subtitle ?></p>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($items as $item): ?>
                <div class="relative overflow-hidden rounded-xl border border-slate-800 bg-slate-950 aspect-[4/3] group cursor-pointer">
                    
                    <!-- Decorative CSS Mockup image area -->
                    <div class="absolute inset-0 flex items-center justify-center transition-transform duration-300 group-hover:scale-105 <?= $item['color'] ?>">
                        <span class="text-2xl font-bold tracking-tight text-white/10 uppercase">Mockup</span>
                    </div>

                    <!-- Overlay Details -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent p-6 flex flex-col justify-end">
                        <span class="text-[10px] font-semibold text-brand-400 uppercase tracking-widest mb-1"><?= htmlspecialchars($item['tag']) ?></span>
                        <h4 class="text-sm font-bold text-white"><?= htmlspecialchars($item['title']) ?></h4>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
