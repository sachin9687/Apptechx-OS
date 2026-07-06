<?php

declare(strict_types=1);

namespace App\Engine;

/**
 * BuilderEngine (Facade Coordinator)
 *
 * Facade coordinating all modules: validation, history tracking, autosaving, publishing, and rendering.
 */
class BuilderEngine
{
    private JsonParser $jsonParser;
    private ComponentRegistry $registry;
    private ThemeEngine $theme;
    private Renderer $renderer;
    private HistoryManager $history;
    private AutosaveManager $autosave;
    private PublishEngine $publishEngine;

    public function __construct()
    {
        $this->jsonParser = new JsonParser();
        $this->registry = new ComponentRegistry();
        $this->theme = new ThemeEngine();
        $this->renderer = new Renderer($this->theme);
        $this->history = new HistoryManager();
        $this->autosave = new AutosaveManager();
        $this->publishEngine = new PublishEngine();
    }

    /**
     * Parse raw JSON layout strings.
     */
    public function parseLayout(string $json): array
    {
        return $this->jsonParser->parse($json);
    }

    /**
     * Get a reusable global section configuration by its ID.
     */
    public function getReusableSection(string $globalId): ?array
    {
        // For shared hosting compatibility, retrieve from session cache or database configuration.
        // We provide a robust pre-registered template map.
        $reusable = session('global_sections') ?? [
            'global_about_us' => [
                'type' => 'about',
                'settings' => [
                    'badge_text' => 'Global Reusable Section',
                    'title' => 'Engineered for scalability and speed',
                    'description' => 'This is a reusable global layout block. Any change made to it will immediately reflect across all web pages referencing this block.',
                    'points' => [
                        'Shared state across directories',
                        'Dynamically compiled on request',
                        'Saves asset database storage'
                    ],
                    'show_visual' => false
                ]
            ]
        ];

        return $reusable[$globalId] ?? null;
    }

    /**
     * Render layout sections dynamically.
     */
    public function render(array|string $layout): void
    {
        $parsed = is_string($layout) ? $this->parseLayout($layout) : $layout;

        // Compile global CSS style variables block from active layout settings theme
        $themeSlug = $parsed['theme_slug'] ?? $parsed[0]['theme_slug'] ?? 'midnight-indigo';
        if (is_array($parsed) && isset($parsed['theme_slug'])) {
            $themeSlug = $parsed['theme_slug'];
        }
        echo $this->theme->compileGlobalStyleBlock((string)$themeSlug);

        foreach ($parsed as $section) {
            // Skip structural theme settings if injected directly in root array
            if (isset($section['theme_slug']) || !is_array($section)) {
                continue;
            }

            // 1. Resolve reusable global component references
            if (!empty($section['global_id'])) {
                $resolved = $this->getReusableSection($section['global_id']);
                if ($resolved) {
                    $section = array_merge($section, $resolved);
                }
            }

            $type = $section['type'] ?? null;
            if (!$type || !$this->registry->has($type)) {
                echo "<!-- Section [{$type}] skipped: Not registered in Component Registry -->\n";
                continue;
            }

            // Fallback default settings if empty
            $settings = $section['settings'] ?? [];
            if (empty($settings)) {
                $settings = $this->registry->getDefaultSettings($type);
            }

            $sectionMeta = [
                'type' => $type,
                'layout' => $section['layout'] ?? 'default',
                'bg_color' => $section['bg_color'] ?? $settings['bg_color'] ?? null,
                'bg_image_url' => $section['bg_image_url'] ?? $settings['bg_image_url'] ?? null,
                'padding' => $section['padding'] ?? $settings['padding'] ?? null,
                'settings' => $settings,
                'sections' => $section['sections'] ?? [] // Nested sections support
            ];

            $components = $section['components'] ?? [];
            $this->renderer->renderSection($sectionMeta, $components);
        }
    }

    /**
     * Save updated page configurations with action label annotations.
     */
    public function saveDraft(array $layout, string $label = 'Layout modified'): void
    {
        // 1. Persist layout draft in autosave cache
        $this->autosave->saveDraft($layout);

        // 2. Add checkpoint to session edit history stack
        $this->history->push($layout, $label);
    }

    /**
     * Retrieve the autosave draft layout.
     */
    public function getDraft(): ?array
    {
        return $this->autosave->getDraft();
    }

    /**
     * Revert the layout configuration to the previous state.
     */
    public function undo(): ?array
    {
        $previous = $this->history->undo();
        if ($previous) {
            $this->autosave->saveDraft($previous);
        }
        return $previous;
    }

    /**
     * Restore the layout configuration to the next state.
     */
    public function redo(): ?array
    {
        $next = $this->history->redo();
        if ($next) {
            $this->autosave->saveDraft($next);
        }
        return $next;
    }

    /**
     * Restore specific layout snapshot index.
     */
    public function restoreIndex(int $index): ?array
    {
        $layout = $this->history->restoreIndex($index);
        if ($layout) {
            $this->autosave->saveDraft($layout);
        }
        return $layout;
    }

    /**
     * Returns full edit history timeline.
     */
    public function getTimeline(): array
    {
        return $this->history->getTimeline();
    }

    /**
     * Publish layout configuration.
     */
    public function publish(int $pageId, array $layout): bool
    {
        $success = $this->publishEngine->publish($pageId, $layout);
        if ($success) {
            $this->autosave->discardDraft();
            $this->history->clear();
        }
        return $success;
    }

    // Accessors for granular needs
    public function getRegistry(): ComponentRegistry { return $this->registry; }
    public function getRenderer(): Renderer { return $this->renderer; }
    public function getTheme(): ThemeEngine { return $this->theme; }
    public function getHistory(): HistoryManager { return $this->history; }
    public function getAutosave(): AutosaveManager { return $this->autosave; }
}
