<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Container;

use PhpDb\Adapter\AdapterInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\Console\Exception\LogicException;
use Webware\Demo\Blog\Console\SeedCommand;

final class SeedCommandFactory
{
    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws LogicException
     */
    public function __invoke(ContainerInterface $container): SeedCommand
    {
        $adapter = $container->get(AdapterInterface::class);

        return new SeedCommand(
            adapter: $adapter,
        );
    }
}
