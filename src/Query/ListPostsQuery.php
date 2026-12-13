<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Query;

use Webware\MessageBus\Query\QueryInterface;

final readonly class ListPostsQuery implements QueryInterface
{
    public function __construct(
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
