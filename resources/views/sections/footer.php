<?php
/**
 * Footer Section Component
 *
 * Displays a standard site footer.
 */
$brand = htmlspecialchars($settings['brand'] ?? 'Apptechx OS');
$copyright = htmlspecialchars($settings['copyright'] ?? date('Y') . ' Apptechx. All rights reserved.');
$links = $settings['links'] ?? [
    ['label' => 'Privacy Policy', 'url' => '#'],
    ['label' => 'Terms of Service', 'url' => '#'],
    ['label' => 'Contact Us', 'url' => '#']
];
?>

<footer class="py-12 bg-slate-950 border-t border-slate-900" <?= $styleAttribute ?>>
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
        
        <div>
            <span class="text-lg font-bold tracking-tight text-white"><?= $brand ?></span>
            <p class="text-xs text-slate-500 mt-2">&copy; <?= $copyright ?></p>
        </div>

        <div class="flex flex-wrap gap-6">
            <?php foreach ($links as $link): ?>
                <a href="<?= htmlspecialchars($link['url']) ?>" class="text-xs text-slate-400 hover:text-slate-100 transition-colors">
                    <?= htmlspecialchars($link['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>

    </div>
</footer>
