<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Container;

use Webware\Demo\Blog\Console\Container\SeedCommandFactory;
use Webware\Demo\Blog\Console\SeedCommand;
use Webware\Demo\Blog\Http\Handler\Container\DashboardPageHandlerFactory;
use Webware\Demo\Blog\Http\Handler\Container\PostDetailPageHandlerFactory;
use Webware\Demo\Blog\Http\Handler\Container\PostListPageHandlerFactory;
use Webware\Demo\Blog\Http\Handler\DashboardPageHandler;
use Webware\Demo\Blog\Http\Handler\PostDetailPageHandler;
use Webware\Demo\Blog\Http\Handler\PostListPageHandler;
use Webware\Demo\Blog\Http\Middleware\Container\DashboardMiddlewareFactory;
use Webware\Demo\Blog\Http\Middleware\Container\PostDetailMiddlewareFactory;
use Webware\Demo\Blog\Http\Middleware\Container\PostListMiddlewareFactory;
use Webware\Demo\Blog\Http\Middleware\DashboardMiddleware;
use Webware\Demo\Blog\Http\Middleware\PostDetailMiddleware;
use Webware\Demo\Blog\Http\Middleware\PostListMiddleware;
use Webware\Demo\Blog\QueryHandler\Container\DashboardHandlerFactory;
use Webware\Demo\Blog\QueryHandler\Container\ListPostsHandlerFactory;
use Webware\Demo\Blog\QueryHandler\Container\PostDetailHandlerFactory;
use Webware\Demo\Blog\QueryHandler\DashboardHandler;
use Webware\Demo\Blog\QueryHandler\ListPostsHandler;
use Webware\Demo\Blog\QueryHandler\PostDetailHandler;
use Webware\Demo\Blog\Repository\AuthorStatsRepository;
use Webware\Demo\Blog\Repository\CommentRepository;
use Webware\Demo\Blog\Repository\CommentStatsRepository;
use Webware\Demo\Blog\Repository\Container\AuthorStatsRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\CommentRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\CommentStatsRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\PostDetailRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\PostRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\PostTagRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\RelatedPostRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\StatsRepositoryFactory;
use Webware\Demo\Blog\Repository\Container\TagStatsRepositoryFactory;
use Webware\Demo\Blog\Repository\PostDetailRepository;
use Webware\Demo\Blog\Repository\PostRepository;
use Webware\Demo\Blog\Repository\PostTagRepository;
use Webware\Demo\Blog\Repository\RelatedPostRepository;
use Webware\Demo\Blog\Repository\StatsRepository;
use Webware\Demo\Blog\Repository\TagStatsRepository;
use Webware\Demo\Blog\RouteProvider;

/**
 * The demo module's container wiring.
 *
 * Repository handlers and their factories live in the Container namespace, which is the
 * only place the persistence boundary admits for composing them.
 *
 * @internal
 */
final class Dependencies
{
    /** @return array<string, mixed> */
    public static function toArray(): array
    {
        return [
            'invokables' => [
                RouteProvider::class => RouteProvider::class,
            ],
            'factories'  => [
                PostRepository::class         => PostRepositoryFactory::class,
                PostTagRepository::class      => PostTagRepositoryFactory::class,
                PostDetailRepository::class   => PostDetailRepositoryFactory::class,
                CommentRepository::class      => CommentRepositoryFactory::class,
                RelatedPostRepository::class  => RelatedPostRepositoryFactory::class,
                StatsRepository::class        => StatsRepositoryFactory::class,
                AuthorStatsRepository::class  => AuthorStatsRepositoryFactory::class,
                TagStatsRepository::class     => TagStatsRepositoryFactory::class,
                CommentStatsRepository::class => CommentStatsRepositoryFactory::class,
                ListPostsHandler::class       => ListPostsHandlerFactory::class,
                PostDetailHandler::class      => PostDetailHandlerFactory::class,
                DashboardHandler::class       => DashboardHandlerFactory::class,
                PostListPageHandler::class    => PostListPageHandlerFactory::class,
                PostDetailPageHandler::class  => PostDetailPageHandlerFactory::class,
                DashboardPageHandler::class   => DashboardPageHandlerFactory::class,
                PostListMiddleware::class     => PostListMiddlewareFactory::class,
                PostDetailMiddleware::class   => PostDetailMiddlewareFactory::class,
                DashboardMiddleware::class    => DashboardMiddlewareFactory::class,
                SeedCommand::class            => SeedCommandFactory::class,
            ],
        ];
    }
}
