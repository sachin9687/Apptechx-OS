<?php
/**
 * Services Section Component
 *
 * Renders a list of services in a responsive card grid.
 */
$title = htmlspecialchars($settings['title'] ?? 'Our Service Capabilities');
$subtitle = htmlspecialchars($settings['subtitle'] ?? 'We offer enterprise-grade capabilities tailored for your product needs.');
$services = $settings['services'] ?? [
    [
        'title' => 'Web Design & Layouts',
        'desc' => 'High-fidelity, responsive layouts designed dynamically using modular sections.',
        'icon' => 'layout'
    ],
    [
        'title' => 'AI Copywriting',
        'desc' => 'Generate headlines, features lists, and body copy optimized for conversions.',
        'icon' => 'pencil'
    ],
    [
        'title' => 'Domain Management',
        'desc' => 'Custom CNAME domain mapping, automated SSL provisioning, and caching.',
        'icon' => 'globe'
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

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($services as $service): ?>
                <div class="p-8 bg-slate-900 border border-slate-800 rounded-xl hover:border-indigo-500/40 hover:-translate-y-1 transition-all duration-200 group">
                    <div class="w-10 h-10 rounded-lg bg-indigo-600/10 text-indigo-400 flex items-center justify-center mb-6 border border-indigo-500/20 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <?php if (($service['icon'] ?? '') === 'layout'): ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/></svg>
                        <?php elseif (($service['icon'] ?? '') === 'pencil'): ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <?php else: ?>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        <?php endif; ?>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-white mb-3"><?= htmlspecialchars($service['title']) ?></h3>
                    <p class="text-sm text-slate-400 leading-relaxed"><?= htmlspecialchars($service['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
