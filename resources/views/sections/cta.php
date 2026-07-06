<?php
/**
 * Call-To-Action (CTA) Section Component
 *
 * Displays a full-width call-to-action layout banner.
 */
$headline = htmlspecialchars($settings['headline'] ?? 'Ready to deploy your site?');
$description = htmlspecialchars($settings['description'] ?? 'Create your custom AI-generated workspace today and enjoy a 14-day free trial.');
$btnText = htmlspecialchars($settings['button_text'] ?? 'Get Started for Free');
$btnUrl = htmlspecialchars($settings['button_url'] ?? '#');
?>

<section class="py-16 bg-slate-900 border-b border-slate-800" <?= $styleAttribute ?>>
    <div class="max-w-6xl mx-auto px-6">
        <div class="relative bg-gradient-to-r from-indigo-900/60 to-purple-900/40 border border-indigo-500/20 rounded-2xl p-8 md:p-12 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8">
            
            <div class="relative z-10 max-w-2xl text-center md:text-left">
                <h2 class="text-2xl md:text-3xl font-extrabold text-white mb-3">
                    <?= $headline ?>
                </h2>
                <p class="text-slate-300 text-sm md:text-base leading-relaxed">
                    <?= $description ?>
                </p>
            </div>

            <div class="relative z-10 shrink-0">
                <a href="<?= $btnUrl ?>" class="inline-block px-6 py-3 rounded-lg text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-500 transition-colors shadow-lg shadow-indigo-600/20">
                    <?= $btnText ?>
                </a>
            </div>

            <!-- Decorative background elements -->
            <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-indigo-600/10 blur-3xl pointer-events: none;"></div>

        </div>
    </div>
</section>
