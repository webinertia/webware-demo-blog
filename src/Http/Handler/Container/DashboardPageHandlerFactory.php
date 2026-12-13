<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Handler\Container;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Http\Handler\DashboardPageHandler;

final class DashboardPageHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): DashboardPageHandler
    {
        return new DashboardPageHandler(
            template: $container->get(TemplateRendererInterface::class),
        );
    }
}
