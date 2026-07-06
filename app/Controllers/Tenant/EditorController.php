<?php

declare(strict_types=1);

namespace App\Controllers\Tenant;

use App\Controllers\BaseController;

/**
 * Editor Controller
 *
 * Manages rendering the visual page builder canvas and processing updates.
 */
class EditorController extends BaseController
{
    /**
     * Show the visual page editor.
     */
    public function index(): void
    {
        // Default layout if session is empty
        $layout = session('editor_layout');
        
        if (!$layout) {
            $layout = [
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
                    'badge_text' => 'About Our Platform',
                    'title' => 'We power teams to build faster',
                    'description' => 'Our mission is to democratise website layout engineering by combining robust components with real-time AI capabilities.',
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
                    ]
                ]
            ];
            session('editor_layout', $layout);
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
        // Validate CSRF / Token if needed, or check AJAX request
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (is_array($data)) {
            session('editor_layout', $data);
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
            $service = new \App\Services\OpenRouterService();
            $layout = $service->generateLayout($prompt);

            // Persist the generated layout in session cache
            session('editor_layout', $layout);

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
}
