<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Middleware\Container;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Http\Middleware\PostListMiddleware;
use Webware\MessageBus\MessageBusInterface;

final class PostListMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostListMiddleware
    {
        return new PostListMiddleware(
            messageBus: $container->get(MessageBusInterface::class),
        );
    }
}
