<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * @phpstan-type TopAuthor array{author: string, posts: int, comments: int}
 */
final readonly class AuthorStatsRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return list<TopAuthor> */
    public function topAuthors(int $limit = 10): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT a.name AS author,
                       COUNT(DISTINCT p.id) AS posts,
                       COUNT(c.id) AS comments
                FROM authors a
                JOIN posts p ON p.author_id = a.id AND p.status = 'published'
                LEFT JOIN comments c ON c.post_id = p.id
                GROUP BY a.id, a.name
                ORDER BY posts DESC, comments DESC, a.name
                LIMIT ?
                SQL,
            parameters: [$limit],
        );

        $authors = [];

        foreach ($rows as $row) {
            $authors[] = [
                'author'   => Rows::string($row['author'] ?? null),
                'posts'    => Rows::int($row['posts'] ?? null),
                'comments' => Rows::int($row['comments'] ?? null),
            ];
        }

        return $authors;
    }
}
