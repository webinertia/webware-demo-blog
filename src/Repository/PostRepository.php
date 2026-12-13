<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

use function is_array;

/**
 * The published feed: one join with the author and a correlated comment count, plus the
 * tags for the page of posts in a second query.
 *
 * Queries are parameterised strings rather than Sql objects: the feed is join and
 * aggregate heavy, and the intent reads better next to the SQL.
 *
 * @phpstan-type PostSummary array{
 *     id: int,
 *     slug: string,
 *     title: string,
 *     excerpt: string,
 *     author: string,
 *     published_at: string,
 *     comments: int,
 *     tags: list<string>
 * }
 */
final readonly class PostRepository
{
    public function __construct(
        private AdapterInterface $adapter,
        private PostTagRepository $tags,
    ) {}

    public function countPublished(): int
    {
        $rows = Rows::read(
            adapter: $this->adapter,
            sql    : "SELECT COUNT(*) AS total FROM posts WHERE status = 'published'",
        );

        return Rows::int($rows[0]['total'] ?? null);
    }

    /**
     * @return list<PostSummary>
     */
    public function publishedFeed(int $limit, int $offset): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT p.id,
                       p.slug,
                       p.title,
                       p.excerpt,
                       a.name AS author,
                       DATE_FORMAT(p.published_at, '%Y-%m-%d') AS published_at,
                       (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comments
                FROM posts p
                JOIN authors a ON a.id = p.author_id
                WHERE p.status = 'published'
                ORDER BY p.published_at DESC, p.id DESC
                LIMIT ? OFFSET ?
                SQL,
            parameters: [$limit, $offset],
        );

        $ids = [];

        foreach ($rows as $row) {
            /** @var mixed $row */
            $ids[] = Rows::int(is_array($row) ? $row['id'] ?? null : null);
        }

        $tags = $this->tags->tagsForPosts(
            ids: $ids,
        );

        $feed = [];

        foreach ($rows as $row) {
            $id     = Rows::int($row['id'] ?? null);
            $feed[] = [
                'id'           => $id,
                'slug'         => Rows::string($row['slug'] ?? null),
                'title'        => Rows::string($row['title'] ?? null),
                'excerpt'      => Rows::string($row['excerpt'] ?? null),
                'author'       => Rows::string($row['author'] ?? null),
                'published_at' => Rows::string($row['published_at'] ?? null),
                'comments'     => Rows::int($row['comments'] ?? null),
                'tags'         => $tags[$id] ?? [],
            ];
        }

        return $feed;
    }
}
