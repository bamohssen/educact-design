<?php

declare(strict_types=1);

namespace Drupal\Tests\educact_design\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests what the module and its base theme leave to the sites.
 *
 * @group educact_design
 */
final class BaseThemeTest extends TestCase {

  /**
   * No file of a directory holds what it leaves to others.
   */
  #[DataProvider('boundaries')]
  public function testDirectoryKeepsItsBoundary(string $directory, string $pattern): void {
    $this->assertSame([], $this->filesMatching($directory, $pattern));
  }

  /**
   * The directories and what they never hold.
   *
   * @return array<string, array{string, string}>
   *   The directory and the pattern.
   */
  public static function boundaries(): array {
    return [
      'the shared styles name no theme' => ['css', '/\b(?:olivero|default_admin|petrole)\b/i'],
      'the shared styles write no text that a site cannot change' => ['css', '/content:\s*"\w/'],
      'the base theme names no content of a site' => [
        'themes/petrole',
        '/notebook|beneficiar|\b(?:pei|pif|pit)\b|educact_(?!design)/i',
      ],
      'the base theme writes no color' => [
        'themes/petrole/css',
        '/:[^;{}]*(?:#[0-9a-f]{3,8}\b|\b(?:rgb|hsl|hwb|oklch)a?\()/i',
      ],
    ];
  }

  /**
   * Returns the files of a directory whose content matches a pattern.
   *
   * @return list<string>
   *   The names of the files.
   */
  private function filesMatching(string $directory, string $pattern): array {
    $found = [];
    $root = dirname(__DIR__, 3);
    foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$directory", \FilesystemIterator::SKIP_DOTS)) as $file) {
      if (preg_match($pattern, (string) file_get_contents($file->getPathname())) === 1) {
        $found[] = $file->getFilename();
      }
    }
    return $found;
  }

}
