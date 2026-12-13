<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Query;

use Webware\MessageBus\Query\QueryInterface;

final readonly class DashboardQuery implements QueryInterface
{
    public function __construct(
        public bool $parallel = true,
    ) {}
}
