<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * One published post with its author and tags.
 *
 * @phpstan-type PostDetail array{
 *     id: int,
 *     slug: string,
 *     title: string,
 *     excerpt: string,
 *     body: string,
 *     author: string,
 *     author_bio: string,
 *     published_at: string,
 *     tags: list<array{name: string, slug: string}>
 * }
 */
final readonly class PostDetailRepository
{
    public function __construct(
        private AdapterInterface $adapter,
        private PostTagRepository $tags,
    ) {}

    /** @return null|PostDetail */
    public function findPublishedBySlug(string $slug): ?array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT p.id,
                       p.slug,
                       p.title,
                       p.excerpt,
                       p.body,
                       a.name AS author,
                       a.bio AS author_bio,
                       DATE_FORMAT(p.published_at, '%Y-%m-%d %H:%i') AS published_at
                FROM posts p
                JOIN authors a ON a.id = p.author_id
                WHERE p.status = 'published' AND p.slug = ?
                LIMIT 1
                SQL,
            parameters: [$slug],
        );

        $row = $rows[0] ?? null;

        if (null === $row) {
            return null;
        }

        $id = Rows::int($row['id'] ?? null);

        return [
            'id'           => $id,
            'slug'         => Rows::string($row['slug'] ?? null),
            'title'        => Rows::string($row['title'] ?? null),
            'excerpt'      => Rows::string($row['excerpt'] ?? null),
            'body'         => Rows::string($row['body'] ?? null),
            'author'       => Rows::string($row['author'] ?? null),
            'author_bio'   => Rows::string($row['author_bio'] ?? null),
            'published_at' => Rows::string($row['published_at'] ?? null),
            'tags'         => $this->tags->tagsForPost(
                postId: $id,
            ),
        ];
    }
}
