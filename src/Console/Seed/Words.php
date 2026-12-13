<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use function count;

/** @internal */
final class Words
{
    public const array ADJECTIVES = [
        'async',
        'coroutine',
        'pooled',
        'streaming',
        'non-blocking',
        'concurrent',
        'deferred',
        'resilient',
        'structured',
        'cooperative',
        'parallel',
        'responsive',
        'incremental',
    ];

    public const array SUBJECTS = [
        'requests',
        'workers',
        'connections',
        'pipelines',
        'queues',
        'handlers',
        'repositories',
        'sessions',
        'responses',
        'coroutines',
        'fibers',
        'schedulers',
        'listeners',
        'profiles',
    ];

    public const array FIRST_NAMES = [
        'Ada',
        'Bart',
        'Cleo',
        'Dana',
        'Emil',
        'Faye',
        'Gus',
        'Hana',
        'Iris',
        'Jory',
        'Kai',
        'Lena',
        'Milo',
        'Nina',
        'Otto',
        'Pia',
        'Quinn',
        'Rhea',
        'Sami',
        'Tova',
    ];

    public const array SURNAMES = [
        'Abernathy',
        'Beaumont',
        'Castellan',
        'Duarte',
        'Ellison',
        'Fontaine',
        'Grimaldi',
        'Hollis',
        'Ibarra',
        'Jansen',
        'Kowalski',
        'Lindqvist',
        'Moreau',
        'Novak',
        'Okonkwo',
    ];

    public const array TAGS = [
        'async',
        'php',
        'mezzio',
        'laminas',
        'databases',
        'sql',
        'pooling',
        'coroutines',
        'benchmarks',
        'testing',
        'performance',
        'observability',
        'tracing',
        'profiling',
        'architecture',
        'design',
        'refactoring',
        'tooling',
        'deployment',
        'containers',
    ];

    /**
     * @param list<string> $list
     */
    public static function pick(array $list, int $index): string
    {
        $count = count($list);

        return 0 === $count ? '' : $list[$index % $count] ?? '';
    }
}
