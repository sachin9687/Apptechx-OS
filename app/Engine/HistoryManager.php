<?php

declare(strict_types=1);

namespace App\Engine;

/**
 * HistoryManager
 *
 * Coordinates layout edit history snapshots, labels, and indexes for undo/redo.
 */
class HistoryManager
{
    private string $sessionKey = 'builder_history_stack';
    private string $indexKey = 'builder_history_active_index';
    private int $maxHistory = 25;

    /**
     * Push a new layout snapshot with a descriptive action label.
     */
    public function push(array $layout, string $label = 'Layout updated'): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $history = $_SESSION[$this->sessionKey] ?? [];
        $index = $_SESSION[$this->indexKey] ?? -1;

        // If we are pushing a new state after undoing, truncate all future/redo actions
        if ($index >= 0 && $index < count($history) - 1) {
            $history = array_slice($history, 0, $index + 1);
        }

        // Avoid pushing identical configurations consecutively
        if (!empty($history) && end($history)['layout'] === $layout) {
            return;
        }

        $history[] = [
            'timestamp' => time(),
            'label' => $label,
            'layout' => $layout
        ];

        // Enforce max stack history bounds
        if (count($history) > $this->maxHistory) {
            array_shift($history);
        }

        $_SESSION[$this->sessionKey] = $history;
        $_SESSION[$this->indexKey] = count($history) - 1;
    }

    /**
     * Revert back to the previous layout state.
     */
    public function undo(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $history = $_SESSION[$this->sessionKey] ?? [];
        $index = $_SESSION[$this->indexKey] ?? -1;

        if ($index > 0) {
            $index--;
            $_SESSION[$this->indexKey] = $index;
            return $history[$index]['layout'];
        }

        return null;
    }

    /**
     * Forward to the next layout state.
     */
    public function redo(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $history = $_SESSION[$this->sessionKey] ?? [];
        $index = $_SESSION[$this->indexKey] ?? -1;

        if ($index < count($history) - 1) {
            $index++;
            $_SESSION[$this->indexKey] = $index;
            return $history[$index]['layout'];
        }

        return null;
    }

    /**
     * Restore specific layout snapshot index.
     */
    public function restoreIndex(int $restoreIdx): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $history = $_SESSION[$this->sessionKey] ?? [];
        if (isset($history[$restoreIdx])) {
            $_SESSION[$this->indexKey] = $restoreIdx;
            return $history[$restoreIdx]['layout'];
        }

        return null;
    }

    /**
     * Returns full edit history timeline list.
     */
    public function getTimeline(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $history = $_SESSION[$this->sessionKey] ?? [];
        $activeIndex = $_SESSION[$this->indexKey] ?? -1;

        $timeline = [];
        foreach ($history as $idx => $item) {
            $timeline[] = [
                'index' => $idx,
                'label' => $item['label'],
                'time' => date('H:i:s', $item['timestamp']),
                'is_active' => ($idx === $activeIndex)
            ];
        }

        return $timeline;
    }

    /**
     * Clears all session history.
     */
    public function clear(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION[$this->sessionKey], $_SESSION[$this->indexKey]);
    }
}

