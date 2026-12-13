<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Query;

use Webware\MessageBus\Query\QueryInterface;

final readonly class PostDetailQuery implements QueryInterface
{
    public function __construct(
        public string $slug,
    ) {}
}
