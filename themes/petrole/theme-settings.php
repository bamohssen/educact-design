<?php

/**
 * @file
 * Theme settings form: the accent colour must stay readable.
 */

declare(strict_types=1);

use Drupal\Core\Form\FormStateInterface;
use Drupal\petrole\BrandColor;

/**
 * Implements hook_form_FORM_ID_alter() for the theme settings form.
 *
 * @phpstan-param array<string, mixed> $form
 */
function petrole_form_system_theme_settings_alter(array &$form, FormStateInterface $form_state): void {
  $form['#validate'][] = 'petrole_settings_validate';
}

/**
 * Refuses an accent colour on which white text is not readable (RGAA).
 *
 * Olivero builds its buttons, links and tabs from this one colour
 * ("base_primary_color") and has no contrast check of its own.
 *
 * @phpstan-param array<string, mixed> $form
 */
function petrole_settings_validate(array &$form, FormStateInterface $form_state): void {
  $color = (string) $form_state->getValue('base_primary_color');
  if ($color !== '' && !BrandColor::isReadable($color)) {
    $form_state->setErrorByName('base_primary_color', t('White text is not readable enough on this color: choose a darker one (contrast of at least 4.5:1).'));
  }
}
