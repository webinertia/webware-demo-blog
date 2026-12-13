<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\QueryHandler\Container;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\QueryHandler\DashboardHandler;
use Webware\Demo\Blog\Repository\AuthorStatsRepository;
use Webware\Demo\Blog\Repository\CommentStatsRepository;
use Webware\Demo\Blog\Repository\StatsRepository;
use Webware\Demo\Blog\Repository\TagStatsRepository;

final class DashboardHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): DashboardHandler
    {
        return new DashboardHandler(
            totals  : $container->get(StatsRepository::class),
            authors : $container->get(AuthorStatsRepository::class),
            tags    : $container->get(TagStatsRepository::class),
            comments: $container->get(CommentStatsRepository::class),
        );
    }
}
