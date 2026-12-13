<?php

declare(strict_types=1);

namespace WebwareTest\Demo\Blog;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webware\Demo\Blog\Console\Seed\Words;

#[CoversClass(Words::class)]
final class WordsTest extends TestCase
{
    #[Test]
    public function pickingFromAnEmptyListYieldsAnEmptyString(): void
    {
        static::assertSame('', Words::pick(
            list : [],
            index: 3,
        ));
    }

    #[Test]
    public function pickingWrapsTheIndexIntoTheList(): void
    {
        static::assertSame('async', Words::pick(
            list : Words::ADJECTIVES,
            index: 0,
        ));
        static::assertSame('async', Words::pick(
            list : Words::ADJECTIVES,
            index: 13,
        ));
        static::assertSame('coroutine', Words::pick(
            list : Words::ADJECTIVES,
            index: 1,
        ));
    }
}
