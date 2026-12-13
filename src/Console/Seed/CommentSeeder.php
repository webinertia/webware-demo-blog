<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use function count;
use function date;
use function mt_rand;

/** @internal */
final readonly class CommentSeeder
{
    public function seed(Inserter $inserter, int $count, int $posts, int $authors, int $now): int
    {
        $rows = [];

        for ($i = 1; $i <= $count; ++$i) {
            $rows[] = [
                mt_rand(
                    min: 1,
                    max: $posts,
                ),
                mt_rand(
                    min: 1,
                    max: $authors,
                ),
                "Comment {$i}: the "
                    . Words::pick(
                        list : Words::ADJECTIVES,
                        index: $i,
                    )
                    . ' part is what I needed.',
                date(
                    format   : 'Y-m-d H:i:s',
                    timestamp: $now - (86_400 * ($i % 120))
                        - mt_rand(
                            min: 0,
                            max: 86_399,
                        ),
                ),
            ];
        }

        $inserter->insert(
            table  : 'comments',
            columns: ['post_id', 'author_id', 'body', 'created_at'],
            rows   : $rows,
        );

        return count($rows);
    }
}
