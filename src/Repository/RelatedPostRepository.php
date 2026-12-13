<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * Posts that share tags with the one being read.
 *
 * @phpstan-type RelatedRow array{slug: string, title: string, author: string, comments: int}
 */
final readonly class RelatedPostRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return list<RelatedRow> */
    public function relatedFor(int $postId, int $limit = 5): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT p.slug,
                       p.title,
                       a.name AS author,
                       (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments
                FROM post_tags mine
                JOIN post_tags theirs ON theirs.tag_id = mine.tag_id AND theirs.post_id <> mine.post_id
                JOIN posts p ON p.id = theirs.post_id AND p.status = 'published'
                JOIN authors a ON a.id = p.author_id
                WHERE mine.post_id = ?
                GROUP BY p.id, p.slug, p.title, a.name
                ORDER BY COUNT(*) DESC, p.published_at DESC
                LIMIT ?
                SQL,
            parameters: [$postId, $limit],
        );

        $related = [];

        foreach ($rows as $row) {
            $related[] = [
                'slug'     => Rows::string($row['slug'] ?? null),
                'title'    => Rows::string($row['title'] ?? null),
                'author'   => Rows::string($row['author'] ?? null),
                'comments' => Rows::int($row['comments'] ?? null),
            ];
        }

        return $related;
    }
}
