<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\QueryHandler\Container;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\QueryHandler\PostDetailHandler;
use Webware\Demo\Blog\Repository\CommentRepository;
use Webware\Demo\Blog\Repository\PostDetailRepository;
use Webware\Demo\Blog\Repository\RelatedPostRepository;

final class PostDetailHandlerFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostDetailHandler
    {
        $posts    = $container->get(PostDetailRepository::class);
        $comments = $container->get(CommentRepository::class);
        $related  = $container->get(RelatedPostRepository::class);

        return new PostDetailHandler(
            posts   : $posts,
            comments: $comments,
            related : $related,
        );
    }
}
