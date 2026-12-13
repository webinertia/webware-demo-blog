<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * @phpstan-type CommentRow array{id: int, author: string, body: string, created_at: string}
 */
final readonly class CommentRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return list<CommentRow> */
    public function commentsFor(int $postId, int $limit = 50): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT c.id,
                       a.name AS author,
                       c.body,
                       DATE_FORMAT(c.created_at, '%Y-%m-%d %H:%i') AS created_at
                FROM comments c
                JOIN authors a ON a.id = c.author_id
                WHERE c.post_id = ?
                ORDER BY c.created_at DESC
                LIMIT ?
                SQL,
            parameters: [$postId, $limit],
        );

        $comments = [];

        foreach ($rows as $row) {
            $comments[] = [
                'id'         => Rows::int($row['id'] ?? null),
                'author'     => Rows::string($row['author'] ?? null),
                'body'       => Rows::string($row['body'] ?? null),
                'created_at' => Rows::string($row['created_at'] ?? null),
            ];
        }

        return $comments;
    }
}
