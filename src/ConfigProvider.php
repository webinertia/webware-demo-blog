<?php

declare(strict_types=1);

namespace Webware\Demo\Blog;

use Webware\Console\ConsoleInterface;
use Webware\MessageBus\ConfigProvider as MessageBusConfigProvider;
use Webware\MessageBus\MessageBusInterface;

/**
 * The demo workload: a blog with joins, aggregates, and a page that fans queries out
 * across the pool.
 *
 * It is a module of its own so the application skeleton keeps only what a skeleton has.
 *
 * @api
 */
final readonly class ConfigProvider
{
    /** @return array<string, mixed> */
    public function getDependencies(): array
    {
        return Container\Dependencies::toArray();
    }

    /** @return array<string, mixed> */
    public function getRouteProviders(): array
    {
        return [
            'route-providers' => [
                RouteProvider::class,
            ],
        ];
    }

    /** @return array<string, mixed> */
    public function getTemplates(): array
    {
        return [
            'map'   => [
                'demo::posts/index'        => __DIR__ . '/../templates/posts/index.phtml',
                'demo::posts/detail'       => __DIR__ . '/../templates/posts/detail.phtml',
                'demo::dashboard'          => __DIR__ . '/../templates/dashboard.phtml',
                'demo::partials/post-card' => __DIR__ . '/../templates/partials/post-card.phtml',
                'demo::partials/comment'   => __DIR__ . '/../templates/partials/comment.phtml',
            ],
            'paths' => [
                'demo' => [__DIR__ . '/../templates'],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies'             => $this->getDependencies(),
            'router'                   => $this->getRouteProviders(),
            'templates'                => $this->getTemplates(),
            ConsoleInterface::class    => [
                'commands' => [
                    'db:seed' => Console\SeedCommand::class,
                ],
            ],
            MessageBusInterface::class => [
                MessageBusConfigProvider::QUERY_MAP_KEY => [
                    Query\ListPostsQuery::class  => QueryHandler\ListPostsHandler::class,
                    Query\PostDetailQuery::class => QueryHandler\PostDetailHandler::class,
                    Query\DashboardQuery::class  => QueryHandler\DashboardHandler::class,
                ],
            ],
        ];
    }
}
