<?php

declare(strict_types=1);

namespace Drupal\educact_design\Hook;

use Drupal\Core\Cache\Cache;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\educact_design\Palette;

/**
 * Puts the palette of the site on every page.
 */
final readonly class PaletteHooks {

  public function __construct(private ConfigFactoryInterface $configFactory) {}

  /**
   * Implements hook_preprocess_HOOK() for the HTML document.
   *
   * @phpstan-param array<string, mixed> $variables
   */
  #[Hook('preprocess_html')]
  public function setPalette(array &$variables): void {
    $settings = $this->configFactory->get(Palette::CONFIG);
    $variables['html_attributes']->setAttribute('data-palette', Palette::fromStored($settings->get(Palette::KEY))->value);
    $variables['#cache']['tags'] = Cache::mergeTags($variables['#cache']['tags'] ?? [], $settings->getCacheTags());
  }

}
