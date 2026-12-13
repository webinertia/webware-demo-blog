<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Handler\Container;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Http\Handler\PostDetailPageHandler;

final class PostDetailPageHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostDetailPageHandler
    {
        return new PostDetailPageHandler(
            template: $container->get(TemplateRendererInterface::class),
        );
    }
}
