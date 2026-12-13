<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use function count;

/** @internal */
final readonly class TagSeeder
{
    public function seed(Inserter $inserter): int
    {
        $rows = [];

        foreach (Words::TAGS as $index => $name) {
            $rows[] = [$name, $name . '-' . ($index + 1)];
        }

        $inserter->insert(
            table  : 'tags',
            columns: ['name', 'slug'],
            rows   : $rows,
        );

        return count($rows);
    }
}
