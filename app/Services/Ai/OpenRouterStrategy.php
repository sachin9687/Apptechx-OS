<?php

declare(strict_types=1);

namespace App\Services\Ai;

use RuntimeException;

/**
 * OpenRouterStrategy
 *
 * Implements layout generations via OpenRouter completions, strictly returning
 * structured layout parameters, copywriting content, and SEO meta tags.
 */
class OpenRouterStrategy implements AiStrategyInterface
{
    private ?string $apiKey;
    private string $model;
    private string $url = 'https://openrouter.ai/api/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = $_ENV['OPENROUTER_API_KEY'] ?? getenv('OPENROUTER_API_KEY') ?: null;
        $this->model = $_ENV['OPENROUTER_MODEL'] ?? getenv('OPENROUTER_MODEL') ?: 'google/gemini-2.5-flash';
    }

    /**
     * Generate visual layout array matching the query.
     */
    public function generateLayout(string $prompt): array
    {
        if (empty($this->apiKey)) {
            return $this->getMockupFallback($prompt);
        }

        $systemPrompt = "You are a backend design assistant for a SaaS website builder. "
            . "You must generate structured website page JSON configurations only. "
            . "You must NEVER output any HTML elements, markdown formatting (such as ```json), conversational text, or footnotes. "
            . "Only return a raw valid JSON object matching this exact schema structure:\n"
            . "{\n"
            . "  \"theme_slug\": \"midnight-indigo\",\n"
            . "  \"seo\": {\n"
            . "    \"title\": \"string (punchy SEO page title)\",\n"
            . "    \"meta_description\": \"string (SEO page description)\",\n"
            . "    \"keywords\": \"string (comma-separated keywords)\"\n"
            . "  },\n"
            . "  \"layout\": [\n"
            . "    {\n"
            . "      \"type\": \"hero\",\n"
            . "      \"settings\": {\n"
            . "        \"show_visual\": true,\n"
            . "        \"blocks\": [\n"
            . "          {\"type\": \"badge\", \"text\": \"badge label text\"},\n"
            . "          {\"type\": \"headline\", \"text\": \"headline title text\"},\n"
            . "          {\"type\": \"subheadline\", \"text\": \"subheadline paragraph text\"},\n"
            . "          {\n"
            . "            \"type\": \"buttons\",\n"
            . "            \"primary\": {\"text\": \"button label\", \"url\": \"#\"},\n"
            . "            \"secondary\": {\"text\": \"button label\", \"url\": \"#\"}\n"
            . "          }\n"
            . "        ]\n"
            . "      }\n"
            . "    },\n"
            . "    {\n"
            . "      \"type\": \"about\",\n"
            . "      \"settings\": {\n"
            . "        \"badge_text\": \"label text\",\n"
            . "        \"title\": \"benefits title\",\n"
            . "        \"description\": \"about paragraph description\",\n"
            . "        \"points\": [\"bullet point 1\", \"bullet point 2\", \"bullet point 3\"],\n"
            . "        \"show_visual\": true\n"
            . "      }\n"
            . "    },\n"
            . "    {\n"
            . "      \"type\": \"services\",\n"
            . "      \"settings\": {\n"
            . "        \"title\": \"services header title\",\n"
            . "        \"subtitle\": \"supporting subtitle description\",\n"
            . "        \"items\": [\n"
            . "          {\"title\": \"service name 1\", \"desc\": \"short description\"},\n"
            . "          {\"title\": \"service name 2\", \"desc\": \"short description\"},\n"
            . "          {\"title\": \"service name 3\", \"desc\": \"short description\"}\n"
            . "        ]\n"
            . "      }\n"
            . "    },\n"
            . "    {\n"
            . "      \"type\": \"pricing\",\n"
            . "      \"settings\": {\n"
            . "        \"title\": \"pricing title\",\n"
            . "        \"subtitle\": \"pricing subtitle\",\n"
            . "        \"items\": [\n"
            . "          {\"name\": \"Starter\", \"price\": \"$19\", \"period\": \"/mo\", \"desc\": \"features description\"},\n"
            . "          {\"name\": \"Pro\", \"price\": \"$49\", \"period\": \"/mo\", \"desc\": \"features description\"}\n"
            . "        ]\n"
            . "      }\n"
            . "    },\n"
            . "    {\n"
            . "      \"type\": \"faq\",\n"
            . "      \"settings\": {\n"
            . "        \"title\": \"Frequently Asked Questions\",\n"
            . "        \"subtitle\": \"FAQ subtext description\",\n"
            . "        \"items\": [\n"
            . "          {\"q\": \"question 1\", \"a\": \"answer text 1\"},\n"
            . "          {\"q\": \"question 2\", \"a\": \"answer text 2\"}\n"
            . "        ]\n"
            . "      }\n"
            . "    },\n"
            . "    {\n"
            . "      \"type\": \"cta\",\n"
            . "      \"settings\": {\n"
            . "        \"title\": \"conversion headline title\",\n"
            . "        \"subtitle\": \"supporting subtext description\",\n"
            . "        \"btn_text\": \"button label\"\n"
            . "      }\n"
            . "    },\n"
            . "    {\n"
            . "      \"type\": \"footer\",\n"
            . "      \"settings\": {\n"
            . "        \"copyright\": \"copyright text line\"\n"
            . "      }\n"
            . "    }\n"
            . "  ]\n"
            . "}\n"
            . "Tailor all text copywriting details to match the context of the user's business description: \"{$prompt}\"";

        $payload = [
            'model' => $this->model,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => "Generate a design layout JSON for: {$prompt}"]
            ]
        ];

        $ch = curl_init($this->url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
            'HTTP-Referer: http://localhost',
            'X-Title: Apptechx Business OS'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 25);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            throw new RuntimeException("OpenRouter API returned HTTP Code {$httpCode}");
        }

        $result = json_decode((string)$response, true);
        $content = $result['choices'][0]['message']['content'] ?? null;

        if (empty($content)) {
            throw new RuntimeException("OpenRouter returned empty content choice.");
        }

        // Clean any code blocks markdown tags
        $content = trim($content);
        if (str_starts_with($content, '```')) {
            $content = preg_replace('/^```(?:json)?|```$/m', '', $content);
            $content = trim($content);
        }

        $decoded = json_decode($content, true);

        // Normalize structured keys or fall back to layout arrays
        if (is_array($decoded)) {
            if (isset($decoded['layout']) && is_array($decoded['layout'])) {
                // Keep structural configurations
                $layout = $decoded['layout'];
                $layout['theme_slug'] = $decoded['theme_slug'] ?? 'midnight-indigo';
                $layout['seo'] = $decoded['seo'] ?? [];
                return $layout;
            }
            if (isset($decoded[0])) {
                return $decoded;
            }
        }

        return $this->getMockupFallback($prompt);
    }

    /**
     * Context-aware visual fallback mockup generator.
     */
    private function getMockupFallback(string $prompt): array
    {
        $promptLower = strtolower($prompt);
        $name = 'Vortex Analytics';
        $headline = 'High Performance Business Orchestration';
        $desc = 'Compile structured database schemas, visual component blocks, and theme customisations in real time.';

        if (str_contains($promptLower, 'coffee') || str_contains($promptLower, 'cafe')) {
            $name = 'The Espresso Lab';
            $headline = 'Precision Roasted Artisanal Coffee';
            $desc = 'We source raw single-origin beans, roasting daily to deliver rich, complex flavors to your table.';
        } elseif (str_contains($promptLower, 'restaurant') || str_contains($promptLower, 'food')) {
            $name = 'Bistro Fusion';
            $headline = 'Aesthetic Culinary Flavors';
            $desc = 'Experience premium seasonal ingredients, handcrafted signature dinner menus, and contactless bookings.';
        }

        return [
            'theme_slug' => 'midnight-indigo',
            'seo' => [
                'title' => "{$name} — Official Homepage",
                'meta_description' => "Explore {$name} services, price models, and common client questions.",
                'keywords' => 'business, builder, design'
            ],
            [
                'type' => 'hero',
                'settings' => [
                    'show_visual' => true,
                    'blocks' => [
                        ['type' => 'badge', 'text' => "Introducing {$name}"],
                        ['type' => 'headline', 'text' => $headline],
                        ['type' => 'subheadline', 'text' => $desc],
                        [
                            'type' => 'buttons',
                            'primary' => ['text' => 'Get Started Now', 'url' => '#'],
                            'secondary' => ['text' => 'Explore Details', 'url' => '#']
                        ]
                    ]
                ]
            ],
            [
                'type' => 'about',
                'settings' => [
                    'badge_text' => 'Why Choose Us',
                    'title' => 'Engineered for modern speed',
                    'description' => 'We coordinate frontend designs and backend databases to deliver clean, production-ready static outputs.',
                    'points' => [
                        'Strict SOLID pattern compliance',
                        'Shared hosting optimized compiles',
                        'Full Canva-style visual builder canvas'
                    ],
                    'show_visual' => true
                ]
            ],
            [
                'type' => 'services',
                'settings' => [
                    'title' => 'Core Services',
                    'subtitle' => 'Highly optimized modules tailored for scale',
                    'items' => [
                        ['title' => 'Visual Canvas Builder', 'desc' => 'Drag block presets, change styling accordions, and preview viewports.'],
                        ['title' => 'Dynamic Theme Presets', 'desc' => 'Compile custom themes or import configs instantly reload-free.'],
                        ['title' => 'Timeline Undo Stack', 'desc' => 'Track descriptive history states to restore checkpoints seamlessly.']
                    ]
                ]
            ],
            [
                'type' => 'pricing',
                'settings' => [
                    'title' => 'Honest, Simple Plans',
                    'subtitle' => 'Select a perfect resource tier for your operations',
                    'items' => [
                        ['name' => 'Starter Sandbox', 'price' => '$19', 'period' => '/mo', 'desc' => 'For creators testing visual layouts.'],
                        ['name' => 'Pro Dashboard', 'price' => '$49', 'period' => '/mo', 'desc' => 'For engineering teams looking for scale.']
                    ]
                ]
            ],
            [
                'type' => 'faq',
                'settings' => [
                    'title' => 'Common Inquiries',
                    'subtitle' => 'Frequently asked questions about Vortex layouts',
                    'items' => [
                        ['q' => 'Is Vortex compatible with static CDNs?', 'a' => 'Yes, Vortex output renders static HTML layout structures suitable for CDNs.'],
                        ['q' => 'Can we export the configurations?', 'a' => 'Absolutely, Vortex structures compile down to simple JSON strings.']
                    ]
                ]
            ],
            [
                'type' => 'cta',
                'settings' => [
                    'title' => 'Start building faster today',
                    'subtitle' => 'Get immediate access to Vortex layouts and theme engines.',
                    'btn_text' => 'Sign Up Now'
                ]
            ],
            [
                'type' => 'footer',
                'settings' => [
                    'copyright' => "© 2026 {$name}. All rights reserved."
                ]
            ]
        ];
    }
}
