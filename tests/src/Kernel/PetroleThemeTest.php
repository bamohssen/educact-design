<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\KernelTests\KernelTestBase;
use Drupal\system\Form\ThemeSettingsForm;
use Drupal\Tests\HttpKernelUiHelperTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that petrole installs on this version of Drupal and draws a page.
 */
#[Group('educact_design')]
#[RunTestsInSeparateProcesses]
final class PetroleThemeTest extends KernelTestBase {

  use HttpKernelUiHelperTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['educact_design', 'system', 'user'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['system', 'user']);
    $this->installEntitySchema('user');
    $this->container->get('theme_installer')->install(['petrole']);
    $this->config('system.theme')->set('default', 'petrole')->save();
    $this->config('system.performance')->set('css.preprocess', FALSE)->save();
  }

  /**
   * The styles load in order: Olivero, the tokens, then those of petrole.
   */
  public function testPageLoadsTheStyles(): void {
    $html = $this->drupalGet('user/login');
    $positions = array_map(static fn (string $file): int|false => strpos($html, $file), [
      'olivero/css/base/base.css',
      'themes/petrole/css/bridge.css',
      'themes/petrole/css/page.css',
      'themes/petrole/css/print.css',
    ]);
    $this->assertNotContains(FALSE, $positions);
    $sorted = $positions;
    sort($sorted);
    $this->assertSame($sorted, $positions);
    $this->assertStringContainsString('educact_design/css/tokens.css', $html);
    $this->assertStringNotContainsString('olivero/css/base/fonts.css', $html);
  }

  /**
   * The settings form refuses a color on which white text is not readable.
   */
  #[TestWith(['#ffff00', TRUE], 'yellow')]
  #[TestWith(['#0f6674', FALSE], 'petrol')]
  public function testSettingsRefuseLightColor(string $color, bool $refused): void {
    $form_state = (new FormState())
      ->setValues(['base_primary_color' => $color])
      ->addBuildInfo('args', ['petrole']);
    $this->container->get('form_builder')->submitForm(ThemeSettingsForm::class, $form_state);
    $this->assertSame($refused, isset($form_state->getErrors()['base_primary_color']));
  }

}
