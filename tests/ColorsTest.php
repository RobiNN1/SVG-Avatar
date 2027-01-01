<?php
/**
 * This file is part of the RobiNN\SVG-Avatar.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\SVGAvatar\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RobiNN\SVGAvatar\Colors;

final class ColorsTest extends TestCase {
    public function testGetRandomColor(): void {
        $this->assertSame('#f44336', Colors::getRandomColor('RobiNN', [
            '#f44336', '#3f51b5', '#f59e0b', '#0ea5e9',
        ]));

        $this->assertSame('#f44336', Colors::getRandomColor('RobiNN', ['red' => '#f44336']));
    }

    public function testGetRandomColorWithoutColors(): void {
        $this->expectException(InvalidArgumentException::class);
        Colors::getRandomColor('RobiNN', []);
    }

    public function testStringToColor(): void {
        $this->assertSame('#3832a8', Colors::stringToColor('RobiNN', 3, 50));
        $this->assertSame('#5a5aa8', Colors::stringToColor('RobiNN', 3, 90));
        $this->assertSame('#3883d0', Colors::stringToColor('RobiNN', 7, 50));
    }

    public function testStringToColorOutsideTheRange(): void {
        $this->assertSame(Colors::stringToColor('RobiNN', 1, 0), Colors::stringToColor('RobiNN', 0, -5));
        $this->assertSame(Colors::stringToColor('RobiNN', 10, 100), Colors::stringToColor('RobiNN', 20, 300));
    }

    public function testGetRgbFromHex(): void {
        $this->assertSame(['11', '22', '33'], Colors::getRgbFromHex('123'));
        $this->assertSame(['11', '22', '33'], Colors::getRgbFromHex('#1234'));
        $this->assertSame(['38', '32', 'a8'], Colors::getRgbFromHex('3832a8'));
        $this->assertSame(['38', '32', 'A8'], Colors::getRgbFromHex('#3832A880'));
    }

    public function testGetReadableColor(): void {
        $this->assertSame('#fff', Colors::getReadableColor('#3832a8'));
        $this->assertSame('#fff', Colors::getReadableColor('#000000'));
        $this->assertSame('#000', Colors::getReadableColor('#ffffff'));
    }

    #[DataProvider('invalidColorProvider')]
    public function testInvalidHex(string $color): void {
        $this->expectException(InvalidArgumentException::class);
        Colors::getRgbFromHex($color);
    }

    /**
     * @return array<int, array{string}>
     */
    public static function invalidColorProvider(): array {
        return [
            [''],
            ['red'],
            ['#12'],
            ['#12345'],
            ['##123'],
            ["#123\n"],
            ['rgb(0, 0, 0)'],
        ];
    }
}
