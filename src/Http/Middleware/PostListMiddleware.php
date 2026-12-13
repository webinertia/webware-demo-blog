<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Middleware;

use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\Demo\Blog\Query\ListPostsQuery;
use Webware\MessageBus\MessageBusInterface;

use function is_numeric;
use function max;

final readonly class PostListMiddleware implements MiddlewareInterface
{
    public const string RESULT_ATTRIBUTE = 'posts_result';

    public function __construct(
        private MessageBusInterface $messageBus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        /** @var mixed $requested */
        $requested = $request->getQueryParams()['page'] ?? null;
        $page      = is_numeric($requested) ? max(1, (int) $requested) : 1;

        $result = $this->messageBus->handle(new ListPostsQuery(
            page: $page,
        ));

        return $handler->handle($request->withAttribute(self::RESULT_ATTRIBUTE, $result->getResult()));
    }
}
