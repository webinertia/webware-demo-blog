<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\QueryHandler;

use InvalidArgumentException;
use Webware\Demo\Blog\Query\ListPostsQuery;
use Webware\Demo\Blog\Repository\PostRepository;
use Webware\MessageBus\MessageInterface;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

use function ceil;
use function max;
use function min;

/**
 * @import-type PostSummary from PostRepository
 *
 * @phpstan-type ListPostsResult array{
 *     posts: list<PostSummary>,
 *     page: int,
 *     pages: int,
 *     total: int,
 *     perPage: int
 * }
 */
final readonly class ListPostsHandler implements QueryHandlerInterface
{
    private const int MAX_PER_PAGE = 50;

    public function __construct(
        private PostRepository $posts,
    ) {}

    /** @throws InvalidArgumentException */
    public function handle(MessageInterface $message): QueryResult
    {
        if (! $message instanceof ListPostsQuery) {
            throw new InvalidArgumentException(
                message: 'Expected a ' . ListPostsQuery::class . ', got ' . $message::class . '.',
            );
        }

        $perPage = min(self::MAX_PER_PAGE, max(1, $message->perPage));
        $total   = $this->posts->countPublished();
        $pages   = max(1, (int) ceil($total / $perPage));
        $page    = min($pages, max(1, $message->page));

        return new QueryResult(
            $message,
            MessageStatus::Success,
            [
                'posts'   => $this->posts->publishedFeed(
                    limit : $perPage,
                    offset: ($page - 1) * $perPage,
                ),
                'page'    => $page,
                'pages'   => $pages,
                'total'   => $total,
                'perPage' => $perPage,
            ],
        );
    }
}
