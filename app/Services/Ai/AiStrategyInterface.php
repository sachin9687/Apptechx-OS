<?php

declare(strict_types=1);

namespace App\Services\Ai;

/**
 * AiStrategyInterface
 *
 * Defines the contract that all concrete AI provider strategies must implement.
 */
interface AiStrategyInterface
{
    /**
     * Generate visual page layouts, copy blocks, FAQs, and SEO tags matching prompts.
     *
     * @param string $prompt Natural language design/content prompt
     * @return array Decoded structured JSON output matching registered presets
     */
    public function generateLayout(string $prompt): array;
}
