<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;

/**
 * @phpstan-type TopTag array{tag: string, posts: int}
 */
final readonly class TagStatsRepository
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /** @return list<TopTag> */
    public function topTags(int $limit = 10): array
    {
        $rows = Rows::read(
            adapter   : $this->adapter,
            sql       : <<<'SQL'
                SELECT t.name AS tag, COUNT(pt.post_id) AS posts
                FROM tags t
                JOIN post_tags pt ON pt.tag_id = t.id
                JOIN posts p ON p.id = pt.post_id AND p.status = 'published'
                GROUP BY t.id, t.name
                ORDER BY posts DESC, t.name
                LIMIT ?
                SQL,
            parameters: [$limit],
        );

        $tags = [];

        foreach ($rows as $row) {
            $tags[] = [
                'tag'   => Rows::string($row['tag'] ?? null),
                'posts' => Rows::int($row['posts'] ?? null),
            ];
        }

        return $tags;
    }
}
