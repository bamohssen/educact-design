<?php

declare(strict_types=1);

namespace Drupal\educact_design\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\ConfigTarget;
use Drupal\Core\Form\FormStateInterface;
use Drupal\educact_design\Palette;

/**
 * The catalogue where the administrator chooses the colors of the site.
 */
final class PaletteForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'educact_design_palette';
  }

  /**
   * {@inheritdoc}
   *
   * @return list<string>
   *   The name of the configuration.
   */
  protected function getEditableConfigNames(): array {
    return [Palette::CONFIG];
  }

  /**
   * {@inheritdoc}
   *
   * @phpstan-param array<string, mixed> $form
   * @phpstan-return array<string, mixed>
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'palette-form';
    $form['#attached']['library'][] = 'educact_design/palette_form';
    $form[Palette::KEY] = [
      '#type' => 'radios',
      '#title' => $this->t('Color palette'),
      '#description' => $this->t('The buttons, texts, grounds and lines of the site change together.'),
      '#required' => TRUE,
      '#options' => [],
      '#config_target' => new ConfigTarget(
        Palette::CONFIG,
        Palette::KEY,
        fromConfig: static fn (mixed $value): string => Palette::fromStored($value)->value,
      ),
    ];
    foreach (Palette::cases() as $palette) {
      $form[Palette::KEY]['#options'][$palette->value] = $palette->label();
      $form[Palette::KEY][$palette->value]['#field_suffix'] = [
        '#type' => 'component',
        '#component' => 'educact_design:palette-preview',
        '#props' => ['palette' => $palette->value],
      ];
    }
    return parent::buildForm($form, $form_state);
  }

}
