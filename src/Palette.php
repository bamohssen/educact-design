<?php

declare(strict_types=1);

namespace Drupal\educact_design;

use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * The palettes of the catalogue: their colors are in css/palettes.css.
 */
enum Palette: string {

  /**
   * The configuration that holds the palette of the site, and its key.
   */
  public const string CONFIG = 'educact_design.settings';
  public const string KEY = 'palette';

  case Petrol = 'petrol';
  case Lagoon = 'lagoon';
  case Sea = 'sea';
  case Indigo = 'indigo';
  case Plum = 'plum';
  case Raspberry = 'raspberry';
  case Terracotta = 'terracotta';
  case Ochre = 'ochre';
  case Cocoa = 'cocoa';
  case Olive = 'olive';
  case Emerald = 'emerald';
  case Slate = 'slate';

  /**
   * Returns the palette of a stored value, petrol when it is unknown.
   */
  public static function fromStored(mixed $value): self {
    return (is_string($value) ? self::tryFrom($value) : NULL) ?? self::Petrol;
  }

  /**
   * Lists the values that the configuration accepts.
   *
   * @return list<string>
   *   The values.
   */
  public static function values(): array {
    return array_column(self::cases(), 'value');
  }

  /**
   * Returns the name shown in the catalogue.
   */
  public function label(): TranslatableMarkup {
    return match ($this) {
      self::Petrol => new TranslatableMarkup('Petrol', options: self::CONTEXT),
      self::Lagoon => new TranslatableMarkup('Lagoon', options: self::CONTEXT),
      self::Sea => new TranslatableMarkup('Sea blue', options: self::CONTEXT),
      self::Indigo => new TranslatableMarkup('Indigo', options: self::CONTEXT),
      self::Plum => new TranslatableMarkup('Plum', options: self::CONTEXT),
      self::Raspberry => new TranslatableMarkup('Raspberry', options: self::CONTEXT),
      self::Terracotta => new TranslatableMarkup('Terracotta', options: self::CONTEXT),
      self::Ochre => new TranslatableMarkup('Ochre', options: self::CONTEXT),
      self::Cocoa => new TranslatableMarkup('Cocoa', options: self::CONTEXT),
      self::Olive => new TranslatableMarkup('Olive', options: self::CONTEXT),
      self::Emerald => new TranslatableMarkup('Emerald', options: self::CONTEXT),
      self::Slate => new TranslatableMarkup('Slate', options: self::CONTEXT),
    };
  }

  /**
   * A color name of the core or of Olivero may have another translation.
   */
  private const array CONTEXT = ['context' => 'Color palette'];

}
