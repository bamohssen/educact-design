<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Unit;

use Drupal\petrole\BrandColor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the rules on the accent colour of the base theme.
 *
 * @group educact_design
 */
final class BrandColorTest extends TestCase {

  /**
   * The default color keeps white text readable.
   */
  public function testDefaultColorIsReadable(): void {
    $this->assertTrue(BrandColor::isReadable(BrandColor::DEFAULT));
    $this->assertGreaterThan(4.5, BrandColor::contrastWithWhite(BrandColor::DEFAULT));
  }

  /**
   * The tokens hold the default color of the theme.
   */
  public function testTokenIsTheDefaultColor(): void {
    $css = (string) file_get_contents(dirname(__DIR__, 3) . '/css/tokens.css');
    $this->assertStringContainsString('--color-brand: ' . BrandColor::DEFAULT . ';', $css);
  }

  /**
   * Known contrasts: black and white are the extremes.
   */
  public function testContrastExtremes(): void {
    $this->assertEqualsWithDelta(21.0, BrandColor::contrastWithWhite('#000000'), 0.01);
    $this->assertEqualsWithDelta(1.0, BrandColor::contrastWithWhite('#ffffff'), 0.01);
  }

  /**
   * A light color is refused, a malformed value too.
   */
  #[DataProvider('unreadableColors')]
  public function testUnreadableColorsAreRefused(string $color): void {
    $this->assertFalse(BrandColor::isReadable($color));
  }

  /**
   * Colors that must be refused.
   *
   * @return array<string, array{string}>
   *   The colors.
   */
  public static function unreadableColors(): array {
    return [
      'yellow' => ['#ffff00'],
      'light grey' => ['#cccccc'],
      'no hash' => ['4f46e5'],
      'short form' => ['#fff'],
      'empty' => [''],
      'named' => ['indigo'],
    ];
  }

}
