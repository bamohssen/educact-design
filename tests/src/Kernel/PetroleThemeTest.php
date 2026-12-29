<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\system\Form\ThemeSettingsForm;
use Drupal\Tests\HttpKernelUiHelperTrait;
use PHPUnit\Framework\Attributes\Group;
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
   * The one color of Olivero would have no effect: the palette replaces it.
   */
  public function testSettingsHideTheColorOfOlivero(): void {
    $form = $this->container->get('form_builder')->getForm(ThemeSettingsForm::class, 'petrole');
    $utilities = $form['olivero_settings']['olivero_utilities'];
    $this->assertFalse($utilities['olivero_color_scheme']['#access']);
    $this->assertArrayNotHasKey('#access', $utilities['mobile_menu_all_widths']);
  }

}
