<?php
/**
 * This file is part of the RobiNN\SVG-Avatar.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\SVGAvatar;

use InvalidArgumentException;

class Colors {
    /**
     * Get a color from a defined array, the same string always gets the same color.
     *
     * @param array<array-key, string> $colors
     */
    public static function getRandomColor(string $string, array $colors): string {
        if ($colors === []) {
            throw new InvalidArgumentException('At least one color is required.');
        }

        $number = array_sum(array_map(ord(...), str_split($string)));

        return array_values($colors)[$number % count($colors)];
    }

    /**
     * Generate a unique color based on string.
     *
     * @param int $uniqueness 1-10, values outside the range are adjusted.
     * @param int $brightness 0-100, values outside the range are adjusted.
     */
    public static function stringToColor(string $string, int $uniqueness, int $brightness): string {
        $uniqueness = max(1, min(10, $uniqueness));
        $brightness = max(0, min(100, $brightness));
        $hash = sha1($string);
        $colors = [];

        // Convert hash into 3 decimal values between 0 and 255
        for ($i = 0; $i < 3; $i++) {
            $rgb_channel = round(
                hexdec(substr($hash, $uniqueness * $i, $uniqueness)) /
                hexdec(str_pad('', $uniqueness, 'F')) * 255
            );

            $rgb_channel = (int) max([$rgb_channel, $brightness]);

            // Convert RGB channel to HEX channel
            $colors[] = str_pad(dechex($rgb_channel), 2, '0', STR_PAD_LEFT);
        }

        return '#'.implode('', $colors);
    }

    /**
     * Get readable text color (black/white) based on a background.
     */
    public static function getReadableColor(string $hex): string {
        [$red, $green, $blue] = self::getRgbFromHex($hex);

        $is_light = (
                hexdec($red) * 299 +
                hexdec($green) * 587 +
                hexdec($blue) * 114
            ) > 130000;

        return $is_light ? '#000' : '#fff';
    }

    /**
     * Get RGB from HEX.
     *
     * @param string $hex 3, 4, 6 or 8 digits with or without #, the alpha channel is ignored.
     *
     * @return array{string, string, string}
     */
    public static function getRgbFromHex(string $hex): array {
        if (preg_match('/^#?(?:[\da-f]{3,4}|[\da-f]{6}|[\da-f]{8})$/iD', $hex) !== 1) {
            throw new InvalidArgumentException(sprintf('"%s" is not a valid HEX color.', $hex));
        }

        $hex = ltrim($hex, '#');

        if (strlen($hex) <= 4) {
            [$red, $green, $blue] = str_split($hex);

            return [$red.$red, $green.$green, $blue.$blue];
        }

        [$red, $green, $blue] = str_split($hex, 2);

        return [$red, $green, $blue];
    }
}
