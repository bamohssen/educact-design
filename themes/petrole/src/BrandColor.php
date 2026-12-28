<?php

declare(strict_types=1);

namespace Drupal\petrole;

/**
 * The accent colour of the theme: format and accessibility rules (RGAA).
 */
final class BrandColor {

  /**
   * The color of the theme when none is configured.
   */
  public const string DEFAULT = '#0f6674';

  /**
   * Minimum contrast of white text on the brand color (WCAG AA, 4.5:1).
   */
  public const float MINIMUM_CONTRAST = 4.5;

  /**
   * Tells whether the value is a #rrggbb color.
   */
  public static function isValid(string $color): bool {
    return preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1;
  }

  /**
   * Returns the contrast ratio between white text and the color.
   */
  public static function contrastWithWhite(string $color): float {
    $channels = array_map(
      static function (int|float $value): float {
        $value /= 255;
        return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
      },
      [hexdec(substr($color, 1, 2)), hexdec(substr($color, 3, 2)), hexdec(substr($color, 5, 2))],
    );
    $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    return 1.05 / ($luminance + 0.05);
  }

  /**
   * Tells whether white text is readable on the color.
   */
  public static function isReadable(string $color): bool {
    return self::isValid($color) && self::contrastWithWhite($color) >= self::MINIMUM_CONTRAST;
  }

}
