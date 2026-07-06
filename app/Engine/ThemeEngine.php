<?php

declare(strict_types=1);

namespace App\Engine;

use InvalidArgumentException;

/**
 * ThemeEngine
 *
 * Compiles styling attributes, custom layout borders, paddings, backgrounds, and responsive device layouts.
 */
class ThemeEngine
{
    /**
     * Preset themes list.
     */
    private array $themes = [
        'midnight-indigo' => [
            'name' => 'Midnight Indigo',
            'colors' => [
                'primary' => '#6366f1',
                'secondary' => '#4f46e5',
                'background' => '#090d16',
                'surface' => '#111827',
                'text' => '#f3f4f6'
            ],
            'fonts' => [
                'heading' => 'Inter',
                'body' => 'Roboto'
            ],
            'buttons' => [
                'padding_y' => '12px',
                'padding_x' => '24px',
                'border_width' => '1px'
            ],
            'radius' => '8px',
            'shadow' => '0 10px 15px -3px rgba(99, 102, 241, 0.2)',
            'icons' => 'feather'
        ],
        'cyberpunk-neon' => [
            'name' => 'Cyberpunk Neon',
            'colors' => [
                'primary' => '#ec4899',
                'secondary' => '#06b6d4',
                'background' => '#05050a',
                'surface' => '#0d0d1a',
                'text' => '#e2e8f0'
            ],
            'fonts' => [
                'heading' => 'Rajdhani',
                'body' => 'Share Tech Mono'
            ],
            'buttons' => [
                'padding_y' => '14px',
                'padding_x' => '28px',
                'border_width' => '2px'
            ],
            'radius' => '0px',
            'shadow' => '0 0 15px rgba(236, 72, 153, 0.4)',
            'icons' => 'lucide'
        ],
        'forest-emerald' => [
            'name' => 'Forest Emerald',
            'colors' => [
                'primary' => '#10b981',
                'secondary' => '#047857',
                'background' => '#060f0e',
                'surface' => '#0c1a18',
                'text' => '#f0fdf4'
            ],
            'fonts' => [
                'heading' => 'Playfair Display',
                'body' => 'Inter'
            ],
            'buttons' => [
                'padding_y' => '10px',
                'padding_x' => '22px',
                'border_width' => '1px'
            ],
            'radius' => '16px',
            'shadow' => '0 8px 24px rgba(16, 185, 129, 0.15)',
            'icons' => 'heroicons'
        ],
        'slate-minimalist' => [
            'name' => 'Slate Minimalist',
            'colors' => [
                'primary' => '#f8fafc',
                'secondary' => '#94a3b8',
                'background' => '#020617',
                'surface' => '#0f172a',
                'text' => '#cbd5e1'
            ],
            'fonts' => [
                'heading' => 'Inter',
                'body' => 'Inter'
            ],
            'buttons' => [
                'padding_y' => '12px',
                'padding_x' => '24px',
                'border_width' => '1px'
            ],
            'radius' => '4px',
            'shadow' => '0 4px 6px -1px rgba(255, 255, 255, 0.05)',
            'icons' => 'feather'
        ]
    ];

    /**
     * Get all pre-registered themes.
     */
    public function getThemes(): array
    {
        return $this->themes;
    }

    /**
     * Retrieve theme configuration by slug.
     */
    public function getTheme(string $slug): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $customThemes = $_SESSION['custom_themes'] ?? [];
        
        if (isset($customThemes[strtolower($slug)])) {
            return $customThemes[strtolower($slug)];
        }

        if (!isset($this->themes[strtolower($slug)])) {
            return $this->themes['midnight-indigo'];
        }

        return $this->themes[strtolower($slug)];
    }

    /**
     * Compile CSS variables and font links into a clean HTML output block.
     */
    public function compileGlobalStyleBlock(string $themeSlug): string
    {
        $theme = $this->getTheme($themeSlug);
        $colors = $theme['colors'] ?? [];
        $fonts = $theme['fonts'] ?? [];
        $buttons = $theme['buttons'] ?? [];
        $radius = $theme['radius'] ?? '8px';
        $shadow = $theme['shadow'] ?? 'none';

        // Load dynamic Google font imports
        $importUrls = [];
        foreach ($fonts as $font) {
            $fontName = str_replace(' ', '+', $font);
            $importUrls[] = "family={$fontName}:wght@300;400;500;700;900";
        }
        $fontLink = '<link rel="preconnect" href="https://fonts.googleapis.com">'
            . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
            . '<link href="https://fonts.googleapis.com/css2?' . implode('&', $importUrls) . '&display=swap" rel="stylesheet">';

        $css = "\n<style id=\"global-theme-variables\">\n";
        $css .= "  :root {\n";
        $css .= "    --primary-color: " . htmlspecialchars($colors['primary'] ?? '#6366f1') . ";\n";
        $css .= "    --secondary-color: " . htmlspecialchars($colors['secondary'] ?? '#4f46e5') . ";\n";
        $css .= "    --background-color: " . htmlspecialchars($colors['background'] ?? '#0f172a') . ";\n";
        $css .= "    --surface-color: " . htmlspecialchars($colors['surface'] ?? '#1e293b') . ";\n";
        $css .= "    --text-color: " . htmlspecialchars($colors['text'] ?? '#ffffff') . ";\n";
        $css .= "    --font-heading: '" . htmlspecialchars($fonts['heading'] ?? 'Inter') . "', sans-serif;\n";
        $css .= "    --font-body: '" . htmlspecialchars($fonts['body'] ?? 'Inter') . "', sans-serif;\n";
        $css .= "    --btn-padding-y: " . htmlspecialchars($buttons['padding_y'] ?? '12px') . ";\n";
        $css .= "    --btn-padding-x: " . htmlspecialchars($buttons['padding_x'] ?? '24px') . ";\n";
        $css .= "    --btn-border-width: " . htmlspecialchars($buttons['border_width'] ?? '1px') . ";\n";
        $css .= "    --border-radius: " . htmlspecialchars($radius) . ";\n";
        $css .= "    --box-shadow: " . htmlspecialchars($shadow) . ";\n";
        $css .= "  }\n";
        
        $css .= "  .bg-slate-950, section.bg-slate-950 { background-color: var(--background-color) !important; }\n";
        $css .= "  .bg-slate-900, section.bg-slate-900 { background-color: var(--surface-color) !important; }\n";
        $css .= "  .text-white { color: var(--text-color) !important; }\n";
        $css .= "  h1, h2, h3, .theme-heading { font-family: var(--font-heading) !important; }\n";
        $css .= "  p, span, li, textarea, input, label { font-family: var(--font-body) !important; }\n";
        $css .= "  .bg-brand-500 { background-color: var(--primary-color) !important; }\n";
        $css .= "  .hover\\:bg-brand-600:hover { background-color: var(--secondary-color) !important; }\n";
        $css .= "  .text-brand-400 { color: var(--primary-color) !important; }\n";
        $css .= "  .border-brand-500\\/20 { border-color: rgba(var(--primary-color), 0.2) !important; }\n";
        $css .= "  .shadow-brand-500\\/25 { box-shadow: var(--box-shadow) !important; }\n";
        
        $css .= "</style>\n";

        return $fontLink . $css;
    }

    /**
     * Export theme configurations to raw JSON string.
     */
    public function exportTheme(string $slug): string
    {
        $theme = $this->getTheme($slug);
        return json_encode($theme, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Import a custom theme JSON string, saving it in active session cache.
     */
    public function importTheme(string $jsonString): string
    {
        $theme = json_decode($jsonString, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($theme)) {
            throw new InvalidArgumentException("Invalid JSON format for theme import: " . json_last_error_msg());
        }

        $name = trim($theme['name'] ?? 'Custom Imported');
        $slug = strtolower(str_replace(' ', '-', $name));

        if (empty($theme['colors']) || empty($theme['fonts'])) {
            throw new InvalidArgumentException("Theme schema must contain 'colors' and 'fonts' configurations.");
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $customThemes = $_SESSION['custom_themes'] ?? [];
        $customThemes[$slug] = $theme;
        $_SESSION['custom_themes'] = $customThemes;

        return $slug;
    }

    /**
     * Compile visual CSS styling attributes and inline responsive media queries.
     *
     * @return array Contains 'id', 'styles' (inline styles), and 'css' (responsive spacing sheet)
     */
    public function compileSectionStyles(array $section): array
    {
        $settings = $section['settings'] ?? [];
        $secId = !empty($section['id']) ? $section['id'] : ('sec-' . uniqid());
        
        $styles = [];

        // 1. Background colors
        if (!empty($section['bg_color'])) {
            $styles[] = "background-color: " . htmlspecialchars($section['bg_color']);
        } elseif (!empty($settings['bg_color'])) {
            $styles[] = "background-color: " . htmlspecialchars($settings['bg_color']);
        }

        // 2. Background image URL
        if (!empty($section['bg_image_url'])) {
            $styles[] = "background-image: url('" . htmlspecialchars($section['bg_image_url']) . "')";
            $styles[] = "background-size: cover; background-position: center";
        } elseif (!empty($settings['bg_image_url'])) {
            $styles[] = "background-image: url('" . htmlspecialchars($settings['bg_image_url']) . "')";
            $styles[] = "background-size: cover; background-position: center";
        }

        // 3. Borders & shadow styles
        if (!empty($settings['border_width'])) {
            $styles[] = "border-width: " . ((int)$settings['border_width']) . "px";
        }
        if (!empty($settings['border_color'])) {
            $styles[] = "border-color: " . htmlspecialchars($settings['border_color']);
        }
        
        $styleAttr = !empty($styles) ? ('style="' . implode('; ', $styles) . '"') : '';

        // 4. Dynamic responsive spacing rules inside inline media queries
        $pt_mobile = (int)($settings['padding_top_mobile'] ?? 40);
        $pb_mobile = (int)($settings['padding_bottom_mobile'] ?? 40);
        $mt_mobile = (int)($settings['margin_top_mobile'] ?? 0);
        $mb_mobile = (int)($settings['margin_bottom_mobile'] ?? 0);

        $pt_tablet = (int)($settings['padding_top_tablet'] ?? 60);
        $pb_tablet = (int)($settings['padding_bottom_tablet'] ?? 60);
        $mt_tablet = (int)($settings['margin_top_tablet'] ?? 0);
        $mb_tablet = (int)($settings['margin_bottom_tablet'] ?? 0);

        $pt_desktop = (int)($settings['padding_top_desktop'] ?? 80);
        $pb_desktop = (int)($settings['padding_bottom_desktop'] ?? 80);
        $mt_desktop = (int)($settings['margin_top_desktop'] ?? 0);
        $mb_desktop = (int)($settings['margin_bottom_desktop'] ?? 0);

        $respCss = "<style>\n";
        $respCss .= "  #{$secId} {\n";
        $respCss .= "    padding-top: {$pt_mobile}px;\n";
        $respCss .= "    padding-bottom: {$pb_mobile}px;\n";
        $respCss .= "    margin-top: {$mt_mobile}px;\n";
        $respCss .= "    margin-bottom: {$mb_mobile}px;\n";
        
        // Add border radius matching settings if exists
        if (!empty($settings['border_radius'])) {
            $radiusMap = [
                'rounded-none' => '0px',
                'rounded-sm' => '2px',
                'rounded' => '4px',
                'rounded-lg' => '8px',
                'rounded-full' => '9999px'
            ];
            $radiusVal = $radiusMap[$settings['border_radius']] ?? '0px';
            $respCss .= "    border-radius: {$radiusVal};\n";
        }
        
        $respCss .= "  }\n";
        $respCss .= "  @media (min-width: 768px) {\n";
        $respCss .= "    #{$secId} {\n";
        $respCss .= "      padding-top: {$pt_tablet}px;\n";
        $respCss .= "      padding-bottom: {$pb_tablet}px;\n";
        $respCss .= "      margin-top: {$mt_tablet}px;\n";
        $respCss .= "      margin-bottom: {$mb_tablet}px;\n";
        $respCss .= "    }\n";
        $respCss .= "  }\n";
        $respCss .= "  @media (min-width: 1024px) {\n";
        $respCss .= "    #{$secId} {\n";
        $respCss .= "      padding-top: {$pt_desktop}px;\n";
        $respCss .= "      padding-bottom: {$pb_desktop}px;\n";
        $respCss .= "      margin-top: {$mt_desktop}px;\n";
        $respCss .= "      margin-bottom: {$mb_desktop}px;\n";
        $respCss .= "    }\n";
        $respCss .= "  }\n";
        $respCss .= "</style>\n";

        return [
            'id' => $secId,
            'styles' => $styleAttr,
            'css' => $respCss
        ];
    }

    /**
     * Resolve responsive visibility classes.
     */
    public function compileVisibilityClass(array $settings): string
    {
        $desktop = $settings['visibility_desktop'] ?? true;
        $tablet = $settings['visibility_tablet'] ?? true;
        $mobile = $settings['visibility_mobile'] ?? true;

        $classes = [];
        if (!$mobile && !$tablet && !$desktop) {
            return 'hidden';
        }

        // Mobile default
        $classes[] = $mobile ? 'block' : 'hidden';
        // Tablet breakpoint
        $classes[] = $tablet ? 'md:block' : 'md:hidden';
        // Desktop breakpoint
        $classes[] = $desktop ? 'lg:block' : 'lg:hidden';

        return implode(' ', $classes);
    }

    /**
     * Resolve responsive font size classes.
     */
    public function compileFontSizeClass(array $settings, string $prefix = 'font_size'): string
    {
        $desktop = $settings["{$prefix}_desktop"] ?? 'text-base';
        $tablet = $settings["{$prefix}_tablet"] ?? 'text-base';
        $mobile = $settings["{$prefix}_mobile"] ?? 'text-base';

        return "{$mobile} md:{$tablet} lg:{$desktop}";
    }
}

