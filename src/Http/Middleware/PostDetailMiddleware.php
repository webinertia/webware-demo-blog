<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Middleware;

use Mezzio\Router\RouteResult;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\Demo\Blog\Query\PostDetailQuery;
use Webware\MessageBus\MessageBusInterface;

use function is_string;

final readonly class PostDetailMiddleware implements MiddlewareInterface
{
    public const string RESULT_ATTRIBUTE = 'post_result';

    public function __construct(
        private MessageBusInterface $messageBus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        /** @var mixed $routeResult */
        $routeResult = $request->getAttribute(RouteResult::class);
        /** @var mixed $slug */
        $slug = $routeResult instanceof RouteResult ? $routeResult->getMatchedParams()['slug'] ?? null : null;

        if (! is_string($slug) || '' === $slug) {
            return $handler->handle($request->withAttribute(self::RESULT_ATTRIBUTE, null));
        }

        $result = $this->messageBus->handle(new PostDetailQuery(
            slug: $slug,
        ));

        return $handler->handle($request->withAttribute(self::RESULT_ATTRIBUTE, $result->getResult()));
    }
}
