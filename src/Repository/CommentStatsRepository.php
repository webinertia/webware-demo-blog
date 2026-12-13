<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * @phpstan-type BusyDay array{day: string, comments: int}
 * @phpstan-type RecentComment array{author: string, post: string, created_at: string}
 */
final readonly class CommentStatsRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return list<BusyDay> */
    public function busiestDays(int $limit = 7): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT DATE(created_at) AS day, COUNT(*) AS comments
                FROM comments
                GROUP BY DATE(created_at)
                ORDER BY comments DESC
                LIMIT ?
                SQL,
            parameters: [$limit],
        );

        $days = [];

        foreach ($rows as $row) {
            $days[] = [
                'day'      => Rows::string($row['day'] ?? null),
                'comments' => Rows::int($row['comments'] ?? null),
            ];
        }

        return $days;
    }

    /** @return list<RecentComment> */
    public function recentComments(int $limit = 10): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT a.name AS author,
                       p.title AS post,
                       DATE_FORMAT(c.created_at, '%Y-%m-%d %H:%i') AS created_at
                FROM comments c
                JOIN authors a ON a.id = c.author_id
                JOIN posts p ON p.id = c.post_id
                ORDER BY c.created_at DESC, c.id DESC
                LIMIT ?
                SQL,
            parameters: [$limit],
        );

        $comments = [];

        foreach ($rows as $row) {
            $comments[] = [
                'author'     => Rows::string($row['author'] ?? null),
                'post'       => Rows::string($row['post'] ?? null),
                'created_at' => Rows::string($row['created_at'] ?? null),
            ];
        }

        return $comments;
    }
}
