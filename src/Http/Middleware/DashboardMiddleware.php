<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Middleware;

use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\Demo\Blog\Query\DashboardQuery;
use Webware\MessageBus\MessageBusInterface;

use function is_string;

final readonly class DashboardMiddleware implements MiddlewareInterface
{
    public const string RESULT_ATTRIBUTE = 'dashboard_result';

    public function __construct(
        private MessageBusInterface $messageBus,
    ) {}

    #[Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        /** @var mixed $mode */
        $mode = $request->getQueryParams()['mode'] ?? null;

        $result = $this->messageBus->handle(
            new DashboardQuery(
                parallel: ! (is_string($mode) && 'serial' === $mode),
            ),
        );

        return $handler->handle($request->withAttribute(self::RESULT_ATTRIBUTE, $result->getResult()));
    }
}
