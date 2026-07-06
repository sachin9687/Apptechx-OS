<?php

declare(strict_types=1);

namespace App\Controllers\Tenant;

use App\Controllers\BaseController;

/**
 * Editor Controller
 *
 * Manages rendering the visual page builder canvas, processing layout updates,
 * triggering AI page compilation, and coordinating theme configs & history timelines.
 */
class EditorController extends BaseController
{
    /**
     * Show the visual page editor.
     */
    public function index(): void
    {
        $engine = new \App\Engine\BuilderEngine();
        $layout = $engine->getDraft();
        
        if (!$layout) {
            // Default layout with structural theme settings registered at root level
            $layout = [
                'theme_slug' => 'midnight-indigo',
                [
                    'type' => 'hero',
                    'settings' => [
                        'show_visual' => true,
                        'blocks' => [
                            ['type' => 'badge', 'text' => 'Introducing Apptechx OS'],
                            ['type' => 'headline', 'text' => 'Build Websites Instantly with AI'],
                            ['type' => 'subheadline', 'text' => 'Generate premium pages, forms, and custom sections using natural language prompts.'],
                            [
                                'type' => 'buttons',
                                'primary' => ['text' => 'Start Building', 'url' => '#'],
                                'secondary' => ['text' => 'Watch Demo', 'url' => '#']
                            ]
                        ]
                    ]
                ],
                [
                    'type' => 'about',
                    'settings' => [
                        'badge_text' => 'About Our Platform',
                        'title' => 'We power teams to build faster',
                        'description' => 'Our mission is to democratise website layout engineering by combining robust components with real-time AI capabilities.',
                        'points' => [
                            'Modular layout orchestration blocks',
                            'Real-time content rewriting helpers',
                            'Integrated SEO meta generators'
                        ],
                        'show_visual' => true,
                    ],
                    'sections' => [
                        [
                            'global_id' => 'global_about_us'
                        ]
                    ]
                ]
            ];
            $engine->saveDraft($layout, 'Initial Layout Loaded');
        }

        view('editor.canvas', [
            'title' => 'Visual Editor — Apptechx Business OS',
            'layout' => $layout
        ]);
    }

    /**
     * Save the visual layout updates.
     */
    public function save(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (is_array($data)) {
            $label = trim((string)request('label')) ?: 'Layout modified';
            $engine = new \App\Engine\BuilderEngine();
            $engine->saveDraft($data, $label);

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Layout saved successfully.']);
            exit;
        }

        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid layout data received.']);
        exit;
    }

    /**
     * Generate website layout blocks via OpenRouter AI.
     */
    public function generate(): void
    {
        $prompt = trim((string)request('prompt'));

        if (empty($prompt)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Please provide a valid website description prompt.']);
            exit;
        }

        try {
            $strategy = new \App\Services\Ai\OpenRouterStrategy();
            $context = new \App\Services\Ai\AiContext($strategy);
            $layout = $context->generate($prompt);

            // Inherit active theme
            $engine = new \App\Engine\BuilderEngine();
            $currentDraft = $engine->getDraft();
            $themeSlug = $currentDraft['theme_slug'] ?? 'midnight-indigo';
            
            if (is_array($layout)) {
                $layout['theme_slug'] = $themeSlug;
            }

            $engine->saveDraft($layout, "AI Generation: '{$prompt}'");

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'layout' => $layout]);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Compile and render raw layout array dynamically into HTML (AJAX render endpoint).
     */
    public function render(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Invalid layout data payload.']);
            exit;
        }

        try {
            $engine = new \App\Engine\BuilderEngine();

            ob_start();
            $engine->render($data);
            $html = ob_get_clean();

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'html' => $html]);
            exit;
        } catch (\Exception $e) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Compile and return the Universal Property Panel form (AJAX properties endpoint).
     */
    public function properties(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        $type = $data['type'] ?? 'hero';
        $settings = $data['settings'] ?? [];

        try {
            $panel = new \App\Engine\PropertyPanel();
            $html = $panel->render($type, $settings);

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'html' => $html]);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Theme management operations (list, switch, export, import).
     */
    public function theme(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];

        $action = $data['action'] ?? 'list';
        $themeEngine = new \App\Engine\ThemeEngine();

        if ($action === 'list') {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'themes' => $themeEngine->getThemes()]);
            exit;
        }

        if ($action === 'export') {
            $slug = $data['slug'] ?? 'midnight-indigo';
            $themeConfig = $themeEngine->exportTheme($slug);
            
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'theme_json' => $themeConfig]);
            exit;
        }

        if ($action === 'import') {
            $json = $data['json'] ?? '';
            try {
                $slug = $themeEngine->importTheme($json);
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'slug' => $slug]);
                exit;
            } catch (\Exception $e) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
                exit;
            }
        }
    }

    /**
     * History stack timeline management operations (timeline, undo, redo).
     */
    public function history(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];
        $action = $data['action'] ?? 'timeline';

        $engine = new \App\Engine\BuilderEngine();

        if ($action === 'timeline') {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'timeline' => $engine->getTimeline()]);
            exit;
        }

        if ($action === 'undo') {
            $layout = $engine->undo();
            if ($layout) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'layout' => $layout]);
                exit;
            }
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'No further undo steps available.']);
            exit;
        }

        if ($action === 'redo') {
            $layout = $engine->redo();
            if ($layout) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'layout' => $layout]);
                exit;
            }
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'No further redo steps available.']);
            exit;
        }
    }

    /**
     * Restore specific history snapshot index.
     */
    public function restore(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];
        
        $index = isset($data['index']) ? (int)$data['index'] : -1;

        if ($index === -1) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Invalid history index reference.']);
            exit;
        }

        try {
            $engine = new \App\Engine\BuilderEngine();
            $layout = $engine->restoreIndex($index);

            if ($layout) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success', 'layout' => $layout]);
                exit;
            }

            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'History snapshot not found at index.']);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Fetch component presets catalog.
     */
    public function library(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];

        $search = $data['search'] ?? '';
        $category = $data['category'] ?? '';

        try {
            $registry = new \App\Engine\ComponentRegistry();
            $presets = $registry->getPresets($search, $category);
            $favorites = $registry->getFavorites();
            $recents = $registry->getRecents();

            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'success',
                'presets' => array_values($presets),
                'favorites' => array_values($favorites),
                'recents' => array_values($recents)
            ]);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Toggle favorite bookmark status of a preset.
     */
    public function favorite(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];
        $preset = $data['preset'] ?? '';

        if (empty($preset)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Preset required.']);
            exit;
        }

        try {
            $registry = new \App\Engine\ComponentRegistry();
            $isFav = $registry->toggleFavorite($preset);

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'is_favorite' => $isFav]);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }

    /**
     * Record recently used preset.
     */
    public function recent(): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];
        $preset = $data['preset'] ?? '';

        if (empty($preset)) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Preset required.']);
            exit;
        }

        try {
            $registry = new \App\Engine\ComponentRegistry();
            $registry->addRecent($preset);

            header('Content-Type: application/json');
            echo json_encode(['status' => 'success']);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }
}
