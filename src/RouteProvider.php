<?php

declare(strict_types=1);

namespace Webware\Demo\Blog;

use Mezzio\Exception\InvalidMiddlewareException;
use Mezzio\MiddlewareFactoryInterface;
use Mezzio\Router\RouteCollectorInterface;
use Mezzio\Router\RouteProviderInterface;
use Override;

final class RouteProvider implements RouteProviderInterface
{
    /** @throws InvalidMiddlewareException */
    #[Override]
    public function registerRoutes(
        RouteCollectorInterface $routeCollector,
        MiddlewareFactoryInterface $middlewareFactory,
    ): void {
        $routeCollector->get(
            '/posts',
            $middlewareFactory->prepare([
                Http\Middleware\PostListMiddleware::class,
                Http\Handler\PostListPageHandler::class,
            ]),
            'posts.list',
        );

        $routeCollector->get(
            '/posts/{slug}',
            $middlewareFactory->prepare([
                Http\Middleware\PostDetailMiddleware::class,
                Http\Handler\PostDetailPageHandler::class,
            ]),
            'posts.detail',
        );

        $routeCollector->get(
            '/dashboard',
            $middlewareFactory->prepare([
                Http\Middleware\DashboardMiddleware::class,
                Http\Handler\DashboardPageHandler::class,
            ]),
            'dashboard',
        );
    }
}
