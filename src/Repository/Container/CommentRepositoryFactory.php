<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository\Container;

use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Webware\Demo\Blog\Repository\CommentRepository;

final class CommentRepositoryFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(ContainerInterface $container): CommentRepository
    {
        $adapter = $container->get(AdapterInterface::class);

        return new CommentRepository(
            adapter: $adapter,
        );
    }
}
