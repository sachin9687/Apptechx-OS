<?php

declare(strict_types=1);

namespace App\Engine;

use InvalidArgumentException;

/**
 * ComponentRegistry (Universal Component System)
 *
 * Dynamically scans resources/components/ to discover components,
 * schemas, default properties, and layout variants/presets without changing core code.
 */
class ComponentRegistry
{
    private string $componentsPath;
    private array $registeredComponents = [];

    public function __construct()
    {
        $this->componentsPath = realpath(__DIR__ . '/../../resources/components') ?: (__DIR__ . '/../../resources/components');
        $this->discover();
    }

    /**
     * Scan resources/components/ folder for subdirectories and auto-register them.
     */
    private function discover(): void
    {
        if (!is_dir($this->componentsPath)) {
            return;
        }

        $dirs = scandir($this->componentsPath);
        foreach ($dirs as $dir) {
            if ($dir === '.' || $dir === '..') {
                continue;
            }

            $dirPath = $this->componentsPath . DIRECTORY_SEPARATOR . $dir;
            if (is_dir($dirPath)) {
                $metaFile = $dirPath . DIRECTORY_SEPARATOR . 'component.json';
                $schemaFile = $dirPath . DIRECTORY_SEPARATOR . 'schema.json';

                if (file_exists($metaFile)) {
                    $meta = json_decode((string)file_get_contents($metaFile), true);
                    $slug = $meta['type'] ?? $meta['slug'] ?? strtolower($dir);

                    $schema = file_exists($schemaFile)
                        ? json_decode((string)file_get_contents($schemaFile), true)
                        : [];

                    $this->registeredComponents[$slug] = [
                        'path' => $dirPath,
                        'meta' => $meta,
                        'schema' => $schema
                    ];
                }
            }
        }
    }

    /**
     * Retrieve all available presets/variants, optionally filtered by category or search.
     */
    public function getPresets(string $search = '', string $category = ''): array
    {
        $presetsList = [];
        $search = strtolower(trim($search));
        $category = strtolower(trim($category));

        foreach ($this->registeredComponents as $type => $comp) {
            $meta = $comp['meta'] ?? [];
            $compCategory = $meta['category'] ?? 'General';
            
            if ($category !== '' && strtolower($compCategory) !== $category) {
                continue;
            }

            $presets = $meta['presets'] ?? [];
            foreach ($presets as $preset) {
                $slug = $preset['slug'] ?? "{$type}-default";
                $name = $preset['name'] ?? "Default {$type}";

                // Filter by search string if specified
                if ($search !== '' && 
                    strpos(strtolower($name), $search) === false && 
                    strpos(strtolower($compCategory), $search) === false && 
                    strpos(strtolower($type), $search) === false) {
                    continue;
                }

                $presetsList[$slug] = [
                    'slug' => $slug,
                    'name' => $name,
                    'type' => $type,
                    'category' => $compCategory,
                    'settings' => $preset['settings'] ?? []
                ];
            }
        }

        return $presetsList;
    }

    /**
     * Toggle favorite status of a preset slug in session.
     */
    public function toggleFavorite(string $presetSlug): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $favs = $_SESSION['library_favorites'] ?? [];
        if (in_array($presetSlug, $favs, true)) {
            $favs = array_values(array_diff($favs, [$presetSlug]));
            $_SESSION['library_favorites'] = $favs;
            return false; // Removed
        } else {
            $favs[] = $presetSlug;
            $_SESSION['library_favorites'] = $favs;
            return true; // Added
        }
    }

    /**
     * Get all favorited presets.
     */
    public function getFavorites(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $favSlugs = $_SESSION['library_favorites'] ?? [];
        $allPresets = $this->getPresets();
        
        $favoritesList = [];
        foreach ($favSlugs as $slug) {
            if (isset($allPresets[$slug])) {
                $favoritesList[] = $allPresets[$slug];
            }
        }

        return $favoritesList;
    }

    /**
     * Add a preset slug to the recently used queue (max 5).
     */
    public function addRecent(string $presetSlug): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $recents = $_SESSION['library_recents'] ?? [];
        
        // Remove duplicate to bump to top/newest
        $recents = array_values(array_diff($recents, [$presetSlug]));
        array_unshift($recents, $presetSlug);

        // Keep last 5 entries
        $recents = array_slice($recents, 0, 5);
        $_SESSION['library_recents'] = $recents;
    }

    /**
     * Get all recently used presets.
     */
    public function getRecents(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $recentSlugs = $_SESSION['library_recents'] ?? [];
        $allPresets = $this->getPresets();

        $recentsList = [];
        foreach ($recentSlugs as $slug) {
            if (isset($allPresets[$slug])) {
                $recentsList[] = $allPresets[$slug];
            }
        }

        return $recentsList;
    }

    /**
     * Check if a component is registered.
     */
    public function has(string $type): bool
    {
        return isset($this->registeredComponents[strtolower($type)]);
    }

    /**
     * Get component detail metadata.
     */
    public function get(string $type): array
    {
        if (!$this->has($type)) {
            throw new InvalidArgumentException("Component [{$type}] is not registered.");
        }
        return $this->registeredComponents[strtolower($type)];
    }

    /**
     * Get default settings for a component.
     */
    public function getDefaultSettings(string $type): array
    {
        $component = $this->get($type);
        $settingsFile = $component['path'] . DIRECTORY_SEPARATOR . 'settings.php';

        if (file_exists($settingsFile)) {
            return require $settingsFile;
        }

        return [];
    }

    /**
     * Get schema configurations.
     */
    public function getSchema(string $type): array
    {
        return $this->get($type)['schema'] ?? [];
    }

    /**
     * Get all discovered components list.
     */
    public function all(): array
    {
        return $this->registeredComponents;
    }
}

