<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository\Container;

use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Repository\PostRepository;
use Webware\Demo\Blog\Repository\PostTagRepository;

final class PostRepositoryFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostRepository
    {
        return new PostRepository(
            adapter: $container->get(AdapterInterface::class),
            tags   : $container->get(PostTagRepository::class),
        );
    }
}
