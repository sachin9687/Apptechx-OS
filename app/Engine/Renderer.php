<?php

declare(strict_types=1);

namespace App\Engine;

use InvalidArgumentException;

/**
 * Renderer
 *
 * Resolves layout templates and generates layout HTML.
 */
class Renderer
{
    private ComponentRegistry $registry;
    private ThemeEngine $themeEngine;

    public function __construct(ThemeEngine $themeEngine)
    {
        $this->themeEngine = $themeEngine;
        $this->registry = new ComponentRegistry();
    }

    /**
     * Render an individual section template dynamically from Registry paths.
     */
    public function renderSection(array $section, array $components = []): void
    {
        $type = strtolower($section['type']);

        if (!$this->registry->has($type)) {
            echo "<!-- Component type [{$type}] not registered in Component Registry -->\n";
            return;
        }

        $componentData = $this->registry->get($type);
        $renderFile = $componentData['path'] . DIRECTORY_SEPARATOR . 'render.php';

        if (!file_exists($renderFile)) {
            echo "<!-- Render template file not found for component [{$type}] -->\n";
            return;
        }

        // Compile styling attributes via ThemeEngine
        $styleAttribute = $this->themeEngine->compileSectionStyles($section);
        
        $settings = is_string($section['settings'] ?? null) 
            ? json_decode($section['settings'], true) 
            : ($section['settings'] ?? []);

        // Pass variables securely using output scope
        $renderer = $this;

        (static function() use ($renderFile, $section, $components, $styleAttribute, $settings, $renderer) {
            extract([
                'section' => $section,
                'components' => $components,
                'styleAttribute' => $styleAttribute,
                'settings' => $settings,
                'themeEngine' => $renderer,
                'engine' => new \App\Engine\BuilderEngine()
            ]);
            require $renderFile;
        })();
    }

    /**
     * Render sidebar editor settings for a component.
     */
    public function renderEditor(string $type, array $settings = []): void
    {
        if (!$this->registry->has($type)) {
            return;
        }

        $componentData = $this->registry->get($type);
        $editorFile = $componentData['path'] . DIRECTORY_SEPARATOR . 'editor.php';

        if (file_exists($editorFile)) {
            (static function() use ($editorFile, $settings) {
                extract(['settings' => $settings]);
                require $editorFile;
            })();
        }
    }

    /**
     * Render compact mockup preview representation of a component.
     */
    public function renderPreview(string $type): void
    {
        if (!$this->registry->has($type)) {
            return;
        }

        $componentData = $this->registry->get($type);
        $previewFile = $componentData['path'] . DIRECTORY_SEPARATOR . 'preview.php';

        if (file_exists($previewFile)) {
            require $previewFile;
        }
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

        // Check if there is an override template for this component inside the registry
        if ($this->registry->has($slug)) {
            $componentData = $this->registry->get($slug);
            $renderFile = $componentData['path'] . DIRECTORY_SEPARATOR . 'render.php';
            if (file_exists($renderFile)) {
                (static function() use ($renderFile, $props, $styles) {
                    extract([
                        'props' => $props,
                        'styles' => $styles,
                        'settings' => $props
                    ]);
                    require $renderFile;
                })();
                return;
            }
        }

        // Fallback inline rendering blocks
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
}
