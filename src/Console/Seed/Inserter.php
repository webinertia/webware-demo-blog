<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use PhpDb\Adapter\AdapterInterface;

use function array_fill;
use function array_slice;
use function ceil;
use function count;
use function implode;

/** @internal */
final readonly class Inserter
{
    public function __construct(
        private AdapterInterface $adapter,
    ) {}

    /**
     * @param list<string>                $columns
     * @param list<list<int|string|null>> $rows
     */
    public function insert(string $table, array $columns, array $rows, int $batch = 500): void
    {
        if ([] === $rows) {
            return;
        }

        $columnList = implode(
            separator: ', ',
            array    : $columns,
        );
        $placeholder =
            '('
            . implode(
                separator: ', ',
                array    : array_fill(
                    start_index: 0,
                    count      : count($columns),
                    value      : '?',
                ),
            )
            . ')';
        $batches = (int) ceil(
            num: count($rows) / $batch,
        );

        for ($index = 0; $index < $batches; ++$index) {
            $chunk = array_slice(
                array : $rows,
                offset: $index * $batch,
                length: $batch,
            );
            $values = implode(
                separator: ', ',
                array    : array_fill(
                    start_index: 0,
                    count      : count($chunk),
                    value      : $placeholder,
                ),
            );
            $params = [];

            foreach ($chunk as $row) {
                foreach ($row as $value) {
                    $params[] = $value;
                }
            }

            $this->adapter->query("INSERT INTO {$table} ({$columnList}) VALUES {$values}", $params);
        }
    }
}
