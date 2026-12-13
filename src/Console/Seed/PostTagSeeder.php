<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use function array_key_exists;
use function count;
use function mt_rand;

/** @internal */
final readonly class PostTagSeeder
{
    public function seed(Inserter $inserter, int $posts, int $tags): int
    {
        $rows = [];

        for ($postId = 1; $postId <= $posts; ++$postId) {
            $picked = [];

            for ($slot = 0; $slot < 3; ++$slot) {
                $tagId = mt_rand(
                    min: 1,
                    max: $tags,
                );

                if (array_key_exists($tagId, $picked)) {
                    continue;
                }

                $picked[$tagId] = true;
                $rows[]         = [$postId, $tagId];
            }
        }

        $inserter->insert(
            table  : 'post_tags',
            columns: ['post_id', 'tag_id'],
            rows   : $rows,
        );

        return count($rows);
    }
}
