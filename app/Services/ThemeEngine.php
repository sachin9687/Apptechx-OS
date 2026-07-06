<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use InvalidArgumentException;

/**
 * Reusable Theme Engine
 *
 * Dynamically renders page sections and nested UI components from the sections library.
 */
class ThemeEngine
{
    private PDO $db;
    private string $sectionsPath;

    public function __construct()
    {
        $this->db = db();
        $this->sectionsPath = __DIR__ . '/../../resources/views/sections/';
    }

    /**
     * Render an entire page by its Database ID.
     *
     * @param int $pageId ID of the page to render
     */
    public function renderPage(int $pageId): void
    {
        // 1. Fetch Page
        $stmt = $this->db->prepare('SELECT * FROM pages WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['id' => $pageId]);
        $page = $stmt->fetch();

        if (!$page) {
            throw new InvalidArgumentException("Page ID [{$pageId}] not found.");
        }

        // 2. Fetch Sections ordered by sort_order
        $stmt = $this->db->prepare('
            SELECT * FROM sections 
            WHERE page_id = :page_id AND is_hidden = 0 
            ORDER BY sort_order ASC
        ');
        $stmt->execute(['page_id' => $pageId]);
        $sections = $stmt->fetchAll();

        // 3. Render each section
        foreach ($sections as $section) {
            // Fetch component instances for this section
            $stmt = $this->db->prepare('
                SELECT c.*, cl.slug as component_slug, cl.category as component_category
                FROM components c
                JOIN component_library cl ON c.component_library_id = cl.id
                WHERE c.section_id = :section_id AND c.is_hidden = 0
                ORDER BY c.sort_order ASC
            ');
            $stmt->execute(['section_id' => $section['id']]);
            $components = $stmt->fetchAll();

            $this->renderSection($section, $components);
        }
    }

    /**
     * Render a page directly from raw structured layout data (array).
     * Useful for template preview, draft reviews, or dummy-data testing.
     *
     * @param array $layoutData Array of sections and components
     */
    public function renderFromLayout(array $layoutData): void
    {
        foreach ($layoutData as $section) {
            if (empty($section['type'])) {
                continue;
            }

            // Normalise section settings
            $sectionMeta = [
                'type' => $section['type'],
                'layout' => $section['layout'] ?? 'default',
                'bg_color' => $section['bg_color'] ?? null,
                'bg_image_url' => $section['bg_image_url'] ?? null,
                'padding' => $section['padding'] ?? null,
                'settings' => $section['settings'] ?? [],
            ];

            $components = $section['components'] ?? [];
            $this->renderSection($sectionMeta, $components);
        }
    }

    /**
     * Render an individual section.
     */
    public function renderSection(array $section, array $components = []): void
    {
        $type = strtolower($section['type']);
        $filePath = realpath($this->sectionsPath . $type . '.php');

        if (!$filePath || !str_starts_with($filePath, realpath($this->sectionsPath))) {
            // Fallback or warning instead of crashing
            echo "<!-- Section template [{$type}] not found in sections folder -->\n";
            return;
        }

        // Prepare section helper values
        $sectionStyle = $this->compileSectionStyles($section);
        $settings = is_string($section['settings'] ?? null) 
            ? json_decode($section['settings'], true) 
            : ($section['settings'] ?? []);

        // Scope variable extraction for safety
        $renderer = $this;

        (static function() use ($filePath, $section, $components, $sectionStyle, $settings, $renderer) {
            extract([
                'section' => $section,
                'components' => $components,
                'styleAttribute' => $sectionStyle,
                'settings' => $settings,
                'themeEngine' => $renderer
            ]);
            require $filePath;
        })();
    }

    /**
     * Render a child component inside a section.
     */
    public function renderComponent(array $component): void
    {
        $props = is_string($component['props'] ?? null)
            ? json_decode($component['props'], true)
            : ($component['props'] ?? []);

        $styles = is_string($component['styles'] ?? null)
            ? json_decode($component['styles'], true)
            : ($component['styles'] ?? []);

        $slug = $component['component_slug'] ?? $component['slug'] ?? 'text';

        // Check if there is an override template for this component inside sections
        $filePath = realpath($this->sectionsPath . 'components/' . $slug . '.php');
        if ($filePath && str_starts_with($filePath, realpath($this->sectionsPath))) {
            (static function() use ($filePath, $props, $styles) {
                extract([
                    'props' => $props,
                    'styles' => $styles
                ]);
                require $filePath;
            })();
            return;
        }

        // Default Inline Render blocks for primitive components if no custom template exists
        switch ($slug) {
            case 'heading':
                $tag = htmlspecialchars($props['level'] ?? 'h2');
                $text = htmlspecialchars($props['text'] ?? '');
                $align = htmlspecialchars($props['align'] ?? 'left');
                echo "<{$tag} style=\"text-align: {$align};\" class=\"theme-heading\">{$text}</{$tag}>";
                break;
            case 'text':
                $text = nl2br(htmlspecialchars($props['text'] ?? ''));
                echo "<p class=\"theme-paragraph\">{$text}</p>";
                break;
            case 'button':
                $label = htmlspecialchars($props['label'] ?? 'Click Here');
                $url = htmlspecialchars($props['url'] ?? '#');
                $variant = htmlspecialchars($props['variant'] ?? 'primary');
                echo "<a href=\"{$url}\" class=\"theme-btn theme-btn-{$variant}\">{$label}</a>";
                break;
            case 'image':
                $src = htmlspecialchars($props['src'] ?? '');
                $alt = htmlspecialchars($props['alt'] ?? '');
                echo "<img src=\"{$src}\" alt=\"{$alt}\" class=\"theme-img\" />";
                break;
            default:
                echo "<!-- Unknown component [{$slug}] -->";
                break;
        }
    }

    /**
     * Compile CSS attributes for a section (padding, bg color, bg image).
     */
    private function compileSectionStyles(array $section): string
    {
        $styles = [];

        if (!empty($section['bg_color'])) {
            $styles[] = "background-color: " . htmlspecialchars($section['bg_color']);
        }

        if (!empty($section['bg_image_url'])) {
            $styles[] = "background-image: url('" . htmlspecialchars($section['bg_image_url']) . "')";
            $styles[] = "background-size: cover";
            $styles[] = "background-position: center";
        }

        // Padding compilation
        $padding = $section['padding'] ?? null;
        if ($padding) {
            $p = is_string($padding) ? json_decode($padding, true) : $padding;
            if (is_array($p)) {
                if (isset($p['top'])) $styles[] = "padding-top: " . ((int)$p['top']) . "px";
                if (isset($p['right'])) $styles[] = "padding-right: " . ((int)$p['right']) . "px";
                if (isset($p['bottom'])) $styles[] = "padding-bottom: " . ((int)$p['bottom']) . "px";
                if (isset($p['left'])) $styles[] = "padding-left: " . ((int)$p['left']) . "px";
            }
        }

        if (empty($styles)) {
            return '';
        }

        return 'style="' . implode('; ', $styles) . '"';
    }
}
