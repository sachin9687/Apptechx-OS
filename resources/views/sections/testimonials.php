<?php
/**
 * Testimonials Section Component
 *
 * Renders user quote blocks inside a responsive card layout.
 */
$title = htmlspecialchars($settings['title'] ?? 'Loved by Creators Worldwide');
$subtitle = htmlspecialchars($settings['subtitle'] ?? 'Read reviews from professionals building sites with our AI builder.');
$items = $settings['items'] ?? [
    [
        'quote' => 'This platform saved us weeks of work. The AI generated a responsive features section and forms in seconds.',
        'author' => 'Sarah Connor',
        'role' => 'CTO, TechCorp',
        'rating' => 5
    ],
    [
        'quote' => 'Building and mapping custom domains has never been this smooth. SSL was auto-configured instantly.',
        'author' => 'Michael Scott',
        'role' => 'Founder, Dunder Devs',
        'rating' => 5
    ]
];
?>

<section class="py-20 md:py-24 bg-slate-950 border-b border-slate-900" <?= $styleAttribute ?>>
    <div class="max-w-6xl mx-auto px-6">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4"><?= $title ?></h2>
            <p class="text-slate-400 font-normal leading-relaxed"><?= $subtitle ?></p>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php foreach ($items as $item): ?>
                <div class="p-8 bg-slate-900 border border-slate-800 rounded-xl flex flex-col justify-between">
                    <div>
                        <!-- Rating Stars -->
                        <div class="flex items-center gap-1 mb-6 text-amber-400">
                            <?php for ($i = 0; $i < ($item['rating'] ?? 5); $i++): ?>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <?php endfor; ?>
                        </div>
                        <p class="text-slate-300 italic mb-6 leading-relaxed">
                            "<?= htmlspecialchars($item['quote']) ?>"
                        </p>
                    </div>
                    <div class="flex items-center gap-4 border-t border-slate-800 pt-6">
                        <div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center font-semibold text-indigo-400 text-sm">
                            <?= substr($item['author'], 0, 1) ?>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white"><?= htmlspecialchars($item['author']) ?></div>
                            <div class="text-xs text-slate-500"><?= htmlspecialchars($item['role']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
