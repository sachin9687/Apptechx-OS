<?php

declare(strict_types=1);

namespace App\Engine;

use InvalidArgumentException;

/**
 * JsonParser
 *
 * Handles parsing, validating, and sanitizing raw JSON layout payloads.
 */
class JsonParser
{
    /**
     * Parse and validate a JSON string into a layout structure.
     *
     * @param string $jsonString Raw input JSON string
     * @return array Decoded layout array
     * @throws InvalidArgumentException if JSON is invalid or malformed
     */
    public function parse(string $jsonString): array
    {
        $jsonString = trim($jsonString);
        if (empty($jsonString)) {
            throw new InvalidArgumentException("Layout JSON payload cannot be empty.");
        }

        $decoded = json_decode($jsonString, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException("Malformed JSON: " . json_last_error_msg());
        }

        if (!is_array($decoded)) {
            throw new InvalidArgumentException("Invalid layout format. Expected JSON array or object.");
        }

        return $decoded;
    }

    /**
     * Safely encodes a layout structure back into a JSON string.
     */
    public function encode(array $layout): string
    {
        $encoded = json_encode($layout, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException("Failed to encode layout to JSON: " . json_last_error_msg());
        }
        return $encoded;
    }
}
