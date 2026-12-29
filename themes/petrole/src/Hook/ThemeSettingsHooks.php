<?php

declare(strict_types=1);

namespace Drupal\petrole\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Theme settings form: the colors are chosen in the catalogue of the palettes.
 */
final class ThemeSettingsHooks {

  /**
   * Implements hook_form_FORM_ID_alter() for the theme settings form.
   *
   * The palette replaces the one color of Olivero, which would have no effect.
   *
   * @phpstan-param array<string, mixed> $form
   */
  #[Hook('form_system_theme_settings_alter')]
  public function hideColorOfOlivero(array &$form): void {
    if (isset($form['olivero_settings']['olivero_utilities']['olivero_color_scheme'])) {
      $form['olivero_settings']['olivero_utilities']['olivero_color_scheme']['#access'] = FALSE;
    }
  }

}
