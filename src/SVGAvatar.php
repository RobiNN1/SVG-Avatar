<?php
/**
 * This file is part of the RobiNN\SVG-Avatar.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\SVGAvatar;

use Stringable;

class SVGAvatar implements Stringable {
    final public const string VERSION = '1.3.0';

    private string $name = '';

    /**
     * @var array<array-key, string>
     */
    private array $backgrounds = [];

    private string $text_color = 'auto';

    private int $size = 48;

    private bool $circle = false;

    private int $radius = 0;

    private string $class = '';

    private int $brightness = 50;

    private int $uniqueness = 3;

    private bool $base64 = false;

    /**
     * Set name, without it the user icon is displayed.
     */
    public function name(string $name): self {
        $this->name = trim((string) preg_replace('/\s+/u', ' ', mb_scrub($name, 'UTF-8')));

        return $this;
    }

    /**
     * Set avatar size, at least 1px.
     */
    public function size(int $pixels): self {
        $this->size = max(1, $pixels);

        return $this;
    }

    /**
     * Display as a circle, ignored if the border radius is set.
     */
    public function circle(): self {
        $this->circle = true;

        return $this;
    }

    /**
     * Set border radius.
     */
    public function radius(int $size): self {
        $this->radius = max(0, $size);

        return $this;
    }

    /**
     * Set CSS class.
     */
    public function class(string $class): self {
        $this->class = $class;

        return $this;
    }

    /**
     * Set colors.
     *
     * @param array<array-key, string> $backgrounds HEX colors, other formats can be used only with a custom text color.
     * @param string                   $text_color  Any CSS color, or `auto` for a readable black/white.
     */
    public function setColors(array $backgrounds, string $text_color = 'auto'): self {
        $this->backgrounds = $backgrounds;
        $this->text_color = $text_color;

        return $this;
    }

    /**
     * Output as base64.
     */
    public function toBase64(): self {
        $this->base64 = true;

        return $this;
    }

    /**
     * Set color brightness.
     *
     * @param int $brightness 0-100, values outside the range are adjusted.
     */
    public function brightness(int $brightness): self {
        $this->brightness = $brightness;

        return $this;
    }

    /**
     * Set color uniqueness.
     *
     * @param int $uniqueness 1-10, values outside the range are adjusted.
     */
    public function uniqueness(int $uniqueness): self {
        $this->uniqueness = $uniqueness;

        return $this;
    }

    /**
     * Create initials from the first and the last word.
     */
    private function initials(string $name): string {
        $words = explode(' ', $name);
        $initials = $this->firstCharacter($words[0]);

        if (count($words) > 1) {
            $initials .= $this->firstCharacter(array_last($words));
        }

        return mb_convert_case($initials, MB_CASE_UPPER_SIMPLE, 'UTF-8');
    }

    /**
     * Get the whole first character, including combining marks and multipart emojis.
     */
    private function firstCharacter(string $word): string {
        return preg_match('/^\X/u', $word, $match) === 1 ? $match[0] : '';
    }

    /**
     * Generate avatar.
     */
    private function generate(): string {
        $seed = $this->name !== '' ? $this->name : ' ';

        if ($this->backgrounds !== []) {
            $background = Colors::getRandomColor($seed, $this->backgrounds);
        } else {
            $background = Colors::stringToColor($seed, $this->uniqueness, $this->brightness);
        }

        $text_color = $this->text_color === 'auto' ? Colors::getReadableColor($background) : $this->text_color;

        return $this->svg($this->escape($this->initials($this->name)), $this->escape($background), $this->escape($text_color));
    }

    private function escape(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1 | ENT_DISALLOWED, 'UTF-8');
    }

    /**
     * Generate SVG.
     */
    private function svg(string $text, string $background, string $text_color): string {
        $size = $this->size;
        $class = $this->class !== '' ? ' class="'.$this->escape($this->class).'"' : '';

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 '.$size.' '.$size.'"'.$class.'>';

        $half = $size / 2;

        if ($this->circle && $this->radius === 0) {
            $svg .= '<circle cx="'.$half.'" cy="'.$half.'" r="'.$half.'" fill="'.$background.'"/>';
        } else {
            $radius = $this->radius !== 0 ? 'rx="'.$this->radius.'" ' : '';
            $svg .= '<rect '.$radius.'width="'.$size.'" height="'.$size.'" fill="'.$background.'"/>';
        }

        $style = 'style="line-height:1" alignment-baseline="middle" text-anchor="middle" dominant-baseline="central"';

        if ($text !== '') {
            $font = $this->base64 ? 'font-family="sans-serif" ' : ''; // Images do not inherit the font from the page.
            $svg .= '<text '.$font.'font-size="'.round($half).'" fill="'.$text_color.'" x="50%" y="50%" dy=".1em" '.$style.'>'.$text.'</text>';
        } else {
            $svg .= '<svg x="'.($half / 2).'" y="'.($half / 2).'" width="'.$half.'" height="'.$half.'" viewBox="0 0 48 48">'.
                '<path fill="'.$text_color.'" d="M44.9 48h-5.8c0-8.4-6.8-15.1-15.1-15.1S8.9 39.8 8.9 48H3.1c0-8 4.4-14.9 11-18.5-4-3-6.6-7.8-'.
                '6.6-13.1C7.5 7.4 15 0 24 0s16.5 7.4 16.5 16.5c0 5.4-2.6 10-6.6 13.1 6.6 3.5 11 10.4 11 18.4zM23.8 5.6c-5.8 0-10.6 4.8-10.6 10.6S18 '.
                '26.9 23.8 26.9s10.6-4.8 10.6-10.6S29.6 5.6 23.8 5.6z"/>'.
                '</svg>';
        }

        return $svg.'</svg>';
    }

    /**
     * Svg to base64.
     */
    private function svgToBase64(string $svg): string {
        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public function __toString(): string {
        $svg = $this->generate();

        if ($this->base64) {
            return $this->svgToBase64($svg);
        }

        return $svg;
    }
}
