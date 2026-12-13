<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * Table totals for the dashboard, in one round trip.
 *
 * @phpstan-type Totals array{
 *     authors: int,
 *     posts: int,
 *     published: int,
 *     tags: int,
 *     comments: int
 * }
 */
final readonly class StatsRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return Totals */
    public function totals(): array
    {
        $rows = Rows::read(
            adapter: $this->adapter,
            sql    : <<<'SQL'
                SELECT (SELECT COUNT(*) FROM authors) AS authors,
                       (SELECT COUNT(*) FROM posts) AS posts,
                       (SELECT COUNT(*) FROM posts WHERE status = 'published') AS published,
                       (SELECT COUNT(*) FROM tags) AS tags,
                       (SELECT COUNT(*) FROM comments) AS comments
                SQL,
        );

        $row = $rows[0] ?? [];

        return [
            'authors'   => Rows::int($row['authors'] ?? null),
            'posts'     => Rows::int($row['posts'] ?? null),
            'published' => Rows::int($row['published'] ?? null),
            'tags'      => Rows::int($row['tags'] ?? null),
            'comments'  => Rows::int($row['comments'] ?? null),
        ];
    }
}
