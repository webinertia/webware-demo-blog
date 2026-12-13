<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\QueryHandler\Container;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\QueryHandler\ListPostsHandler;
use Webware\Demo\Blog\Repository\PostRepository;

final class ListPostsHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): ListPostsHandler
    {
        $posts = $container->get(PostRepository::class);

        return new ListPostsHandler(
            posts: $posts,
        );
    }
}
