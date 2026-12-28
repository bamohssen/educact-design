<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Unit;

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
  public function testColorIsReadableOnItsGround(string $color, string $ground, float $minimum): void {
    $tokens = $this->tokens();
    $this->assertGreaterThanOrEqual($minimum, $this->contrast($tokens[$color], $tokens[$ground]));
  }

  /**
   * The colors and their grounds.
   *
   * @return iterable<string, array{string, string, float}>
   *   The color, the ground and the minimum contrast.
   */
  public static function pairs(): iterable {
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
   * Reads the colors written in the shared tokens.
   *
   * @return array<string, string>
   *   The hexadecimal colors, keyed by token name without "--color-".
   */
  private function tokens(): array {
    $css = (string) file_get_contents(dirname(__DIR__, 3) . '/css/tokens.css');
    preg_match_all('/--color-([a-z-]+): (#[0-9a-f]{6});/', $css, $matches);
    return array_combine($matches[1], $matches[2]);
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
