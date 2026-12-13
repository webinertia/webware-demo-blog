<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use function count;
use function date;

/** @internal */
final readonly class AuthorSeeder
{
    public function seed(Inserter $inserter, int $count, int $now): int
    {
        $rows = [];

        for ($i = 1; $i <= $count; ++$i) {
            $rows[] = [
                Words::pick(
                    list : Words::FIRST_NAMES,
                    index: $i,
                )
                    . ' '
                    . Words::pick(
                        list : Words::SURNAMES,
                        index: $i,
                    ),
                "author{$i}@example.test",
                'Writes about '
                    . Words::pick(
                        list : Words::ADJECTIVES,
                        index: $i,
                    )
                    . ' '
                    . Words::pick(
                        list : Words::SUBJECTS,
                        index: $i,
                    )
                    . '.',
                date(
                    format   : 'Y-m-d H:i:s',
                    timestamp: $now - (86_400 * (400 - ($i % 400))),
                ),
            ];
        }

        $inserter->insert(
            table  : 'authors',
            columns: ['name', 'email', 'bio', 'created_at'],
            rows   : $rows,
        );

        return count($rows);
    }
}
