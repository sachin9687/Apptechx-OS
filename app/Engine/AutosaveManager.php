<?php

declare(strict_types=1);

namespace App\Engine;

/**
 * AutosaveManager
 *
 * Coordinates periodic background autosaving configurations for layouts.
 */
class AutosaveManager
{
    private string $autosaveSessionKey = 'builder_autosave';
    private string $lastSavedKey = 'builder_last_saved_time';

    /**
     * Save the active layout as an autosaved draft.
     */
    public function saveDraft(array $layout): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION[$this->autosaveSessionKey] = $layout;
        $_SESSION[$this->lastSavedKey] = time();
    }

    /**
     * Retrieve the latest autosaved draft.
     */
    public function getDraft(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION[$this->autosaveSessionKey] ?? null;
    }

    /**
     * Get the UNIX timestamp of the last autosave event.
     */
    public function getLastSavedTime(): ?int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION[$this->lastSavedKey] ?? null;
    }

    /**
     * Discard the active autosaved draft.
     */
    public function discardDraft(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION[$this->autosaveSessionKey], $_SESSION[$this->lastSavedKey]);
    }
}

