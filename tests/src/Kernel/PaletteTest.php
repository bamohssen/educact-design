<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Kernel;

use Drupal\Core\Form\FormState;
use Drupal\Core\Url;
use Drupal\educact_design\Form\PaletteForm;
use Drupal\educact_design\Palette;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\HttpKernelUiHelperTrait;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the choice of the palette of the site.
 */
#[Group('educact_design')]
#[RunTestsInSeparateProcesses]
final class PaletteTest extends KernelTestBase {

  use HttpKernelUiHelperTrait;
  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['dynamic_page_cache', 'educact_design', 'page_cache', 'system', 'user'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['system', 'user', 'educact_design']);
    $this->installEntitySchema('user');
    $this->container->get('theme_installer')->install(['petrole']);
    $this->config('system.theme')->set('default', 'petrole')->save();
  }

  /**
   * The choice is on the pages at once, even on those in cache.
   */
  public function testChoiceChangesThePages(): void {
    $this->assertStringContainsString('data-palette="petrol"', $this->drupalGet('user/login'));
    $this->assertSame([], $this->submit('plum'));
    $this->assertStringContainsString('data-palette="plum"', $this->drupalGet('user/login'));
  }

  /**
   * A value out of the catalogue is refused.
   */
  public function testUnknownPaletteIsRefused(): void {
    $this->assertArrayHasKey(Palette::KEY, $this->submit('pink'));
    $this->assertStringContainsString('data-palette="petrol"', $this->drupalGet('user/login'));
  }

  /**
   * A site without the setting, or with a palette that is gone, stays petrol.
   */
  public function testMissingSetting(): void {
    $this->config(Palette::CONFIG)->delete();
    $this->assertStringContainsString('data-palette="petrol"', $this->drupalGet('user/login'));
    $this->assertSame([], $this->submit('olive'));
    $this->assertSame('olive', $this->config(Palette::CONFIG)->get(Palette::KEY));
    $this->assertSame(Palette::Petrol, Palette::fromStored('gone'));
  }

  /**
   * The form shows each palette in its own colors.
   */
  public function testCatalogue(): void {
    $form = $this->container->get('form_builder')->getForm(PaletteForm::class);
    $html = (string) $this->container->get('renderer')->renderRoot($form);
    foreach (Palette::values() as $value) {
      $this->assertMatchesRegularExpression('/class="[^"]*palette-preview[^"]*"[^>]*data-palette="' . $value . '"/', $html);
    }
  }

  /**
   * Only the administrator of the themes chooses.
   */
  public function testAccess(): void {
    $url = Url::fromRoute('educact_design.palette');
    $this->createUser();
    $this->assertFalse($url->access($this->createUser(['access administration pages'])));
    $this->assertTrue($url->access($this->createUser(['administer themes'])));
  }

  /**
   * Submits the form.
   *
   * @return array<string, mixed>
   *   The errors.
   */
  private function submit(string $palette): array {
    $form_state = (new FormState())->setValues([Palette::KEY => $palette]);
    $this->container->get('form_builder')->submitForm(PaletteForm::class, $form_state);
    return $form_state->getErrors();
  }

}
