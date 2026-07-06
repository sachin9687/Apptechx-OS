<?php

declare(strict_types=1);

namespace App\Services\Ai;

/**
 * AiContext
 *
 * Coordinates execution of the active AiStrategyInterface provider strategy.
 */
class AiContext
{
    private AiStrategyInterface $strategy;

    public function __construct(AiStrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    /**
     * Swap the active AI provider strategy dynamically.
     */
    public function setStrategy(AiStrategyInterface $strategy): void
    {
        $this->strategy = $strategy;
    }

    /**
     * Dispatch layout generation requests.
     */
    public function generate(string $prompt): array
    {
        return $this->strategy->generateLayout($prompt);
    }
}
