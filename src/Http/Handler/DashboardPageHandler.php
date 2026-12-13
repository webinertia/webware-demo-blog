<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Http\Handler;

use Laminas\Diactoros\Exception\InvalidArgumentException;
use Laminas\Diactoros\Response\HtmlResponse;
use Mezzio\Template\TemplateRendererInterface;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Webware\Demo\Blog\Http\Middleware\DashboardMiddleware;

use function is_array;

final readonly class DashboardPageHandler implements RequestHandlerInterface
{
    public function __construct(
        private TemplateRendererInterface $template,
    ) {}

    /** @throws InvalidArgumentException */
    #[Override]
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @var mixed $data */
        $data = $request->getAttribute(DashboardMiddleware::RESULT_ATTRIBUTE);

        if (! is_array($data)) {
            return new HtmlResponse('Unable to load the dashboard', 500);
        }

        /** @var array<non-empty-string, mixed> $params */
        $params = $data;

        return new HtmlResponse($this->template->render('demo::dashboard', $params));
    }
}
