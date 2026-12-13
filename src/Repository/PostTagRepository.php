<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

use function array_fill;
use function count;
use function implode;

/**
 * Tag reads: the tag names for a page of posts, and the tagged rows for one post.
 */
final readonly class PostTagRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return list<array{name: string, slug: string}> */
    public function tagsForPost(int $postId): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT t.name, t.slug
                FROM post_tags pt
                JOIN tags t ON t.id = pt.tag_id
                WHERE pt.post_id = ?
                ORDER BY t.name
                SQL,
            parameters: [$postId],
        );

        $tags = [];

        foreach ($rows as $row) {
            $tags[] = [
                'name' => Rows::string($row['name'] ?? null),
                'slug' => Rows::string($row['slug'] ?? null),
            ];
        }

        return $tags;
    }

    /**
     * @param list<int> $ids
     *
     * @return array<int, list<string>>
     */
    public function tagsForPosts(array $ids): array
    {
        if ([] === $ids) {
            return [];
        }

        $placeholders = implode(
            separator: ',',
            array    : array_fill(
                start_index: 0,
                count      : count($ids),
                value      : '?',
            ),
        );

        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<SQL
                SELECT pt.post_id, t.name
                FROM post_tags pt
                JOIN tags t ON t.id = pt.tag_id
                WHERE pt.post_id IN ({$placeholders})
                ORDER BY t.name
                SQL,
            parameters: $ids,
        );

        $grouped = [];

        foreach ($rows as $row) {
            $grouped[Rows::int($row['post_id'] ?? null)][] = Rows::string($row['name'] ?? null);
        }

        return $grouped;
    }
}
