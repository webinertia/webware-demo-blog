<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository\Container;

use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Repository\PostDetailRepository;
use Webware\Demo\Blog\Repository\PostTagRepository;

final class PostDetailRepositoryFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): PostDetailRepository
    {
        return new PostDetailRepository(
            adapter: $container->get(AdapterInterface::class),
            tags   : $container->get(PostTagRepository::class),
        );
    }
}
