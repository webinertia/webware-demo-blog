<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Handler\Container;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Http\Handler\PostListPageHandler;

final class PostListPageHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostListPageHandler
    {
        return new PostListPageHandler(
            template: $container->get(TemplateRendererInterface::class),
        );
    }
}
