<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Unit;

use Drupal\educact_design\Palette;
use Drupal\petrole\BrandColor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the contrast of the shared colors, in pairs (RGAA).
 *
 * @group educact_design
 */
final class TokenContrastTest extends TestCase {

  /**
   * Minimum contrast of a text on its ground (WCAG 1.4.3).
   */
  private const float TEXT = 4.5;

  /**
   * Minimum contrast of the border of a field (WCAG 1.4.11).
   */
  private const float BORDER = 3.0;

  /**
   * Each color stays readable on the grounds where the themes put it.
   */
  #[DataProvider('pairs')]
  public function testColorIsReadableOnItsGround(Palette $palette, string $color, string $ground, float $minimum): void {
    $tokens = $this->tokens($palette);
    $this->assertGreaterThanOrEqual($minimum, $this->contrast($tokens[$color], $tokens[$ground]));
  }

  /**
   * The colors and their grounds.
   *
   * @return iterable<string, array{\Drupal\educact_design\Palette, string, string, float}>
   *   The palette, the color, the ground and the minimum contrast.
   */
  public static function pairs(): iterable {
    foreach (Palette::cases() as $palette) {
      foreach (self::pairsOfPalette() as $name => $pair) {
        yield "$palette->value: $name" => [$palette, ...$pair];
      }
    }
  }

  /**
   * The colors and their grounds, the same in every palette.
   *
   * @return iterable<string, array{string, string, float}>
   *   The color, the ground and the minimum contrast.
   */
  private static function pairsOfPalette(): iterable {
    $grounds = [
      'ink' => ['surface', 'fill', 'brand-tint'],
      'ink-soft' => ['surface', 'fill', 'brand-tint'],
      'brand' => ['surface', 'fill', 'brand-tint'],
      'surface' => ['brand', 'brand-dark'],
      'warning' => ['surface'],
      'danger' => ['surface', 'fill'],
    ];
    foreach ($grounds as $color => $list) {
      foreach ($list as $ground) {
        yield "$color on $ground" => [$color, $ground, self::TEXT];
      }
    }
    yield 'field on surface' => ['field', 'surface', self::BORDER];
    yield 'field on fill' => ['field', 'fill', self::BORDER];
    yield 'chart on surface' => ['chart', 'surface', self::BORDER];
  }

  /**
   * Every palette of the catalogue gives all the colors of petrol, no other.
   */
  public function testPalettesAreComplete(): void {
    $css = $this->read('tokens.css') . $this->read('palettes.css');
    preg_match_all('/\[data-palette="([a-z]+)"\]/', $css, $matches);
    $this->assertEqualsCanonicalizing(Palette::values(), $matches[1]);
    $names = array_keys($this->colors(Palette::Petrol));
    $this->assertCount(9, $names);
    foreach (Palette::cases() as $palette) {
      $this->assertSame($names, array_keys($this->colors($palette)), $palette->value);
    }
  }

  /**
   * Reads the colors of a palette, and those that no palette changes.
   *
   * @return array<string, string>
   *   The hexadecimal colors, keyed by token name without "--color-".
   */
  private function tokens(Palette $palette): array {
    preg_match('/\n:root \{(.+?)\n\}/s', $this->read('tokens.css'), $matches);
    return $this->colors($palette) + $this->parse($matches[1]);
  }

  /**
   * Reads the colors of a palette.
   *
   * @return array<string, string>
   *   The hexadecimal colors, keyed by token name without "--color-".
   */
  private function colors(Palette $palette): array {
    $file = $palette === Palette::Petrol ? 'tokens.css' : 'palettes.css';
    preg_match("/\\[data-palette=\"$palette->value\"\\] \\{(.+?)\\n\\}/s", $this->read($file), $matches);
    return $this->parse($matches[1] ?? '');
  }

  /**
   * Finds the colors of a rule.
   *
   * @return array<string, string>
   *   The hexadecimal colors, keyed by token name without "--color-".
   */
  private function parse(string $rule): array {
    preg_match_all('/--color-([a-z-]+): (#[0-9a-f]{6});/', $rule, $matches);
    return array_combine($matches[1], $matches[2]);
  }

  /**
   * Reads a shared style sheet.
   */
  private function read(string $file): string {
    return (string) file_get_contents(dirname(__DIR__, 3) . "/css/$file");
  }

  /**
   * Returns the contrast ratio between two colors.
   *
   * The ratio of two contrasts with white: the white cancels out.
   */
  private function contrast(string $first, string $second): float {
    $contrasts = [BrandColor::contrastWithWhite($first), BrandColor::contrastWithWhite($second)];
    return max($contrasts) / min($contrasts);
  }

}
