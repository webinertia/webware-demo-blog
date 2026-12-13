<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Middleware\Container;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Http\Middleware\DashboardMiddleware;
use Webware\MessageBus\MessageBusInterface;

final class DashboardMiddlewareFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): DashboardMiddleware
    {
        return new DashboardMiddleware(
            messageBus: $container->get(MessageBusInterface::class),
        );
    }
}
