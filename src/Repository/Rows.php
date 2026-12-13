<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Repository;

use PhpDb\Adapter\AdapterInterface;
use PhpDb\ResultSet\ResultSetInterface;

use function is_numeric;
use function is_scalar;

/**
 * Reads parameterised rows and coerces the driver's scalar values.
 *
 * PDO returns every column as a string unless native prepares are in play, so the
 * repositories widen once here instead of at every call site.
 *
 * @internal
 */
final class Rows
{
    public static function int(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }

    /**
     * @param list<mixed> $parameters
     *
     * @return list<array<array-key, mixed>>
     */
    public static function read(AdapterInterface $adapter, string $sql, array $parameters = []): array
    {
        $result = $adapter->query($sql, $parameters);

        if (! $result instanceof ResultSetInterface) {
            return [];
        }

        /** @var ResultSetInterface<array<array-key, mixed>> $result */
        $rows = [];

        foreach ($result as $row) {
            $rows[] = $row;
        }

        return $rows;
    }

    public static function string(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }
}
