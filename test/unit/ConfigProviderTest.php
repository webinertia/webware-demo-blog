<?php

declare(strict_types=1);

namespace WebwareTest\Demo\Blog;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webware\Console\ConsoleInterface;
use Webware\Demo\Blog\ConfigProvider;
use Webware\Demo\Blog\Console\SeedCommand;
use Webware\Demo\Blog\Query\ListPostsQuery;
use Webware\Demo\Blog\QueryHandler\ListPostsHandler;
use Webware\Demo\Blog\Repository\PostRepository;
use Webware\Demo\Blog\RouteProvider;
use Webware\MessageBus\ConfigProvider as MessageBusConfigProvider;
use Webware\MessageBus\MessageBusInterface;

#[CoversClass(ConfigProvider::class)]
final class ConfigProviderTest extends TestCase
{
    #[Test]
    public function theDependenciesWireTheRepositoriesThroughFactories(): void
    {
        $dependencies = new ConfigProvider()->getDependencies();

        static::assertArrayHasKey(PostRepository::class, $dependencies['factories']);
        static::assertContains(RouteProvider::class, $dependencies['invokables']);
    }

    #[Test]
    public function theProviderWiresTheModule(): void
    {
        $config = new ConfigProvider()();

        static::assertContains(RouteProvider::class, $config['router']['route-providers']);
        static::assertSame(
            SeedCommand::class,
            $config[ConsoleInterface::class]['commands']['db:seed'],
        );
        static::assertSame(
            ListPostsHandler::class,
            $config[MessageBusInterface::class][MessageBusConfigProvider::QUERY_MAP_KEY][ListPostsQuery::class],
        );
        static::assertArrayHasKey('demo::posts/index', $config['templates']['map']);
        static::assertArrayHasKey('demo::dashboard', $config['templates']['map']);
    }
}
