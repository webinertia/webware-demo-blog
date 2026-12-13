<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use function count;
use function date;
use function mt_rand;
use function str_repeat;
use function ucfirst;

/** @internal */
final readonly class PostSeeder
{
    public function seed(Inserter $inserter, int $count, int $authors, int $now): int
    {
        $rows = [];

        for ($i = 1; $i <= $count; ++$i) {
            $adjective = Words::pick(
                list : Words::ADJECTIVES,
                index: $i,
            );
            $subject = Words::pick(
                list : Words::SUBJECTS,
                index: $i,
            );
            $body = str_repeat(
                string: "This post covers {$adjective} {$subject} in practice.\n\nWe measure the cost, keep the pool warm, and show where the time goes.\n\n",
                times : 3,
            );

            $rows[] = [
                mt_rand(
                    min: 1,
                    max: $authors,
                ),
                "post-{$i}-{$adjective}-{$subject}",
                ucfirst($adjective) . " {$subject}, part {$i}",
                "A worked example about {$adjective} {$subject}.",
                $body,
                0 === ($i % 10) ? 'draft' : 'published',
                date(
                    format   : 'Y-m-d H:i:s',
                    timestamp: $now - (86_400 * ($i % 180)) - ($i * 60),
                ),
            ];
        }

        $inserter->insert(
            table  : 'posts',
            columns: ['author_id', 'slug', 'title', 'excerpt', 'body', 'status', 'published_at'],
            rows   : $rows,
            batch  : 250,
        );

        return count($rows);
    }
}
