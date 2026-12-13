<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\QueryHandler;

use Async\OperationCanceledException;
use InvalidArgumentException;
use Throwable;
use Webware\Demo\Blog\Query\DashboardQuery;
use Webware\Demo\Blog\Repository\AuthorStatsRepository;
use Webware\Demo\Blog\Repository\CommentStatsRepository;
use Webware\Demo\Blog\Repository\StatsRepository;
use Webware\Demo\Blog\Repository\TagStatsRepository;
use Webware\MessageBus\MessageInterface;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

use function Async\await_all_or_fail;
use function Async\spawn;
use function hrtime;

/**
 * Runs the dashboard's independent aggregate queries either concurrently or serially.
 *
 * Each query is one coroutine, so in parallel mode they suspend on their own pooled
 * connection instead of queueing behind the previous result set. The serial mode exists
 * so the difference is visible in the response instead of being asserted.
 *
 * @import-type Totals from StatsRepository
 * @import-type TopAuthor from AuthorStatsRepository
 * @import-type TopTag from TagStatsRepository
 * @import-type BusyDay from CommentStatsRepository
 * @import-type RecentComment from CommentStatsRepository
 *
 * @phpstan-type DashboardResult array{
 *     mode: string,
 *     elapsed_ms: float,
 *     timings: array<string, float>,
 *     totals: Totals,
 *     topAuthors: list<TopAuthor>,
 *     topTags: list<TopTag>,
 *     busiestDays: list<BusyDay>,
 *     recentComments: list<RecentComment>
 * }
 * @phpstan-type Outcome array{result: array<array-key, mixed>, ms: float}
 * @phpstan-type Outcomes array{
 *     totals: Outcome,
 *     topAuthors: Outcome,
 *     topTags: Outcome,
 *     busiestDays: Outcome,
 *     recentComments: Outcome
 * }
 */
final readonly class DashboardHandler implements QueryHandlerInterface
{
    public function __construct(
        private StatsRepository $totals,
        private AuthorStatsRepository $authors,
        private TagStatsRepository $tags,
        private CommentStatsRepository $comments,
    ) {}

    /**
     * @param callable(): array<array-key, mixed> $task
     *
     * @return Outcome
     */
    private static function measure(callable $task): array
    {
        $startedAt = hrtime(true);
        $result    = $task();

        return [
            'result' => $result,
            'ms'     => (hrtime(true) - $startedAt) / 1_000_000,
        ];
    }

    /**
     * @throws Throwable
     * @throws OperationCanceledException
     */
    public function handle(MessageInterface $message): QueryResult
    {
        if (! $message instanceof DashboardQuery) {
            throw new InvalidArgumentException(
                message: 'Expected a ' . DashboardQuery::class . ', got ' . $message::class . '.',
            );
        }

        $tasks = [
            'totals'         => $this->totalsTask(...),
            'topAuthors'     => $this->topAuthorsTask(...),
            'topTags'        => $this->topTagsTask(...),
            'busiestDays'    => $this->busiestDaysTask(...),
            'recentComments' => $this->recentCommentsTask(...),
        ];

        $startedAt = hrtime(true);

        /** @var Outcomes $outcomes */
        $outcomes = $message->parallel
            ? $this->concurrently(
                tasks: $tasks,
            )
            : $this->serially(
                tasks: $tasks,
            );

        $elapsed = (hrtime(true) - $startedAt) / 1_000_000;

        return new QueryResult(
            $message,
            MessageStatus::Success,
            [
                'mode'           => $message->parallel ? 'parallel' : 'serial',
                'elapsed_ms'     => $elapsed,
                'timings'        => [
                    'totals'         => $outcomes['totals']['ms'],
                    'topAuthors'     => $outcomes['topAuthors']['ms'],
                    'topTags'        => $outcomes['topTags']['ms'],
                    'busiestDays'    => $outcomes['busiestDays']['ms'],
                    'recentComments' => $outcomes['recentComments']['ms'],
                ],
                'totals'         => $outcomes['totals']['result'],
                'topAuthors'     => $outcomes['topAuthors']['result'],
                'topTags'        => $outcomes['topTags']['result'],
                'busiestDays'    => $outcomes['busiestDays']['result'],
                'recentComments' => $outcomes['recentComments']['result'],
            ],
        );
    }

    /** @return list<BusyDay> */
    private function busiestDaysTask(): array
    {
        return $this->comments->busiestDays(
            limit: 7,
        );
    }

    /**
     * @param array<string, callable(): array<array-key, mixed>> $tasks
     *
     * @return array<string, mixed>
     *
     * @throws Throwable
     * @throws OperationCanceledException
     */
    private function concurrently(array $tasks): array
    {
        $coroutines = [];

        foreach ($tasks as $name => $task) {
            $coroutines[$name] = spawn(self::measure(...), $task);
        }

        return await_all_or_fail(
            triggers: $coroutines,
        );
    }

    /** @return list<RecentComment> */
    private function recentCommentsTask(): array
    {
        return $this->comments->recentComments(
            limit: 10,
        );
    }

    /**
     * @param array<string, callable(): array<array-key, mixed>> $tasks
     *
     * @return array<string, mixed>
     */
    private function serially(array $tasks): array
    {
        $outcomes = [];

        foreach ($tasks as $name => $task) {
            $outcomes[$name] = self::measure(
                task: $task,
            );
        }

        return $outcomes;
    }

    /** @return list<TopAuthor> */
    private function topAuthorsTask(): array
    {
        return $this->authors->topAuthors(
            limit: 10,
        );
    }

    /** @return list<TopTag> */
    private function topTagsTask(): array
    {
        return $this->tags->topTags(
            limit: 10,
        );
    }

    /** @return Totals */
    private function totalsTask(): array
    {
        return $this->totals->totals();
    }
}
