<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\QueryHandler;

use InvalidArgumentException;
use Webware\Demo\Blog\Query\PostDetailQuery;
use Webware\Demo\Blog\Repository\CommentRepository;
use Webware\Demo\Blog\Repository\PostDetailRepository;
use Webware\Demo\Blog\Repository\RelatedPostRepository;
use Webware\MessageBus\MessageInterface;
use Webware\MessageBus\MessageStatus;
use Webware\MessageBus\Query\QueryResult;
use Webware\MessageBus\QueryHandlerInterface;

/**
 * @import-type CommentRow from CommentRepository
 * @import-type PostDetail from PostDetailRepository
 * @import-type RelatedRow from RelatedPostRepository
 *
 * @phpstan-type PostDetailResult array{
 *     post: PostDetail,
 *     comments: list<CommentRow>,
 *     related: list<RelatedRow>
 * }
 */
final readonly class PostDetailHandler implements QueryHandlerInterface
{
    public function __construct(
        private PostDetailRepository $posts,
        private CommentRepository $comments,
        private RelatedPostRepository $related,
    ) {}

    /** @throws InvalidArgumentException */
    public function handle(MessageInterface $message): QueryResult
    {
        if (! $message instanceof PostDetailQuery) {
            throw new InvalidArgumentException(
                message: 'Expected a ' . PostDetailQuery::class . ', got ' . $message::class . '.',
            );
        }

        $post = $this->posts->findPublishedBySlug(
            slug: $message->slug,
        );

        if (null === $post) {
            return new QueryResult($message, MessageStatus::Failure, null);
        }

        return new QueryResult(
            $message,
            MessageStatus::Success,
            [
                'post'     => $post,
                'comments' => $this->comments->commentsFor(
                    postId: $post['id'],
                ),
                'related'  => $this->related->relatedFor(
                    postId: $post['id'],
                ),
            ],
        );
    }
}
