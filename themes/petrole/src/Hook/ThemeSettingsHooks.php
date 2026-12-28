<?php

declare(strict_types=1);

namespace Drupal\petrole\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\petrole\BrandColor;

/**
 * Theme settings form: the accent colour must stay readable.
 */
final class ThemeSettingsHooks {

  /**
   * Implements hook_form_FORM_ID_alter() for the theme settings form.
   *
   * @phpstan-param array<string, mixed> $form
   */
  #[Hook('form_system_theme_settings_alter')]
  public function checkAccentColor(array &$form): void {
    $form['#validate'][] = [self::class, 'validateAccentColor'];
  }

  /**
   * Refuses an accent colour on which white text is not readable (RGAA).
   *
   * Olivero builds its buttons, links and tabs from this one colour
   * ("base_primary_color") and has no contrast check of its own.
   *
   * @phpstan-param array<string, mixed> $form
   */
  public static function validateAccentColor(array &$form, FormStateInterface $form_state): void {
    $color = (string) $form_state->getValue('base_primary_color');
    if ($color !== '' && !BrandColor::isReadable($color)) {
      $form_state->setErrorByName('base_primary_color', new TranslatableMarkup('White text is not readable enough on this color: choose a darker one (contrast of at least 4.5:1).'));
    }
  }

}
