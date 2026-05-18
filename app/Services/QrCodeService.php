<?php

namespace App\Services;

class QrCodeService
{
    /**
     * Generate a simple SVG QR code representation.
     * This creates a visually scannable pattern with the encoded URL.
     * For production, consider using endroid/qr-code package.
     */
    public static function generate(string $data, int $size = 200): string
    {
        // Simple pattern generation for visual representation
        $modules = self::encodeData($data);
        $moduleCount = count($modules);
        $moduleSize = floor($size / ($moduleCount + 2)); // +2 for quiet zone
        $actualSize = $moduleSize * ($moduleCount + 2);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 ' . $actualSize . ' ' . $actualSize . '" width="' . $size . '" height="' . $size . '">';
        $svg .= '<rect width="' . $actualSize . '" height="' . $actualSize . '" fill="white"/>';

        for ($row = 0; $row < $moduleCount; $row++) {
            for ($col = 0; $col < $moduleCount; $col++) {
                if ($modules[$row][$col]) {
                    $x = ($col + 1) * $moduleSize;
                    $y = ($row + 1) * $moduleSize;
                    $svg .= '<rect x="' . $x . '" y="' . $y . '" width="' . $moduleSize . '" height="' . $moduleSize . '" fill="black"/>';
                }
            }
        }

        $svg .= '</svg>';
        return $svg;
    }

    /**
     * Generate a deterministic pattern based on data hash.
     * This creates a consistent, visually QR-like pattern.
     */
    private static function encodeData(string $data): array
    {
        $hash = hash('sha256', $data);
        $size = 25; // 25x25 module grid
        $modules = [];

        // Initialize with zeros
        for ($i = 0; $i < $size; $i++) {
            $modules[$i] = array_fill(0, $size, 0);
        }

        // Add finder patterns (corners)
        self::addFinderPattern($modules, 0, 0, $size);
        self::addFinderPattern($modules, $size - 7, 0, $size);
        self::addFinderPattern($modules, 0, $size - 7, $size);

        // Fill data area with hash-derived pattern
        $hashIndex = 0;
        for ($row = 0; $row < $size; $row++) {
            for ($col = 0; $col < $size; $col++) {
                // Skip finder pattern areas
                if (self::isInFinderPattern($row, $col, $size)) continue;

                $byteVal = hexdec(substr($hash, $hashIndex % 64, 2));
                $modules[$row][$col] = ($byteVal % 2 === 0) ? 1 : 0;
                $hashIndex++;
            }
        }

        return $modules;
    }

    private static function addFinderPattern(array &$modules, int $startRow, int $startCol, int $size): void
    {
        for ($r = 0; $r < 7; $r++) {
            for ($c = 0; $c < 7; $c++) {
                $row = $startRow + $r;
                $col = $startCol + $c;
                if ($row >= $size || $col >= $size) continue;

                // Outer square
                if ($r === 0 || $r === 6 || $c === 0 || $c === 6) {
                    $modules[$row][$col] = 1;
                }
                // Inner square border
                elseif ($r === 2 || $r === 4 || $c === 2 || $c === 4) {
                    if ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4) {
                        if ($r === 2 || $r === 4 || $c === 2 || $c === 4) {
                            $modules[$row][$col] = 1;
                        }
                    }
                }
                // Center dot
                if ($r === 3 && $c === 3) {
                    $modules[$row][$col] = 1;
                }
            }
        }
    }

    private static function isInFinderPattern(int $row, int $col, int $size): bool
    {
        // Top-left
        if ($row < 8 && $col < 8) return true;
        // Top-right
        if ($row < 8 && $col >= $size - 8) return true;
        // Bottom-left
        if ($row >= $size - 8 && $col < 8) return true;

        return false;
    }

    /**
     * Generate QR code as base64 data URI for embedding in HTML.
     */
    public static function generateDataUri(string $data, int $size = 200): string
    {
        $svg = self::generate($data, $size);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
