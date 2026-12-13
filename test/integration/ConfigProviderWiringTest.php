<?php

declare(strict_types=1);

namespace WebwareTestIntegration\Demo\Blog;

use JsonException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Webware\Demo\Blog\ConfigProvider;

use function class_exists;
use function file_get_contents;
use function json_decode;

use const JSON_THROW_ON_ERROR;

/**
 * Guards the wiring contract between composer.json and this package.
 *
 * The component must install into any Webware application, so a reference to a host
 * application namespace is a defect, not a detail.
 */
#[CoversClass(ConfigProvider::class)]
final class ConfigProviderWiringTest extends TestCase
{
    /** @throws JsonException */
    private static function composerJson(): string
    {
        return (string) file_get_contents(__DIR__ . '/../../composer.json');
    }

    /** @throws JsonException */
    #[Test]
    public function composerDeclaresTheProviderThisPackageShips(): void
    {
        /** @var array{extra: array{laminas: array{'config-provider': string}}} $composer */
        $composer = json_decode(self::composerJson(), associative: true, flags: JSON_THROW_ON_ERROR);

        static::assertSame(
            ConfigProvider::class,
            $composer['extra']['laminas']['config-provider'],
        );
        static::assertTrue(class_exists(ConfigProvider::class));
    }

    #[Test]
    public function noSourceFileNamesTheHostApplication(): void
    {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(__DIR__ . '/../../src'),
        );

        foreach ($files as $file) {
            if (! $file instanceof SplFileInfo || ! $file->isFile() || 'php' !== $file->getExtension()) {
                continue;
            }

            static::assertStringNotContainsString(
                'App' . '\\' . 'Demo',
                (string) file_get_contents($file->getPathname()),
                $file->getPathname(),
            );
        }
    }
}
