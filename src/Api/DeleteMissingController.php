<?php

namespace ErnestDefoe\Detour\Api;

use ErnestDefoe\Detour\Log\Missing;
use Laminas\Diactoros\Response\EmptyResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class DeleteMissingController implements RequestHandlerInterface
{
    use Admin;

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $this->admin($request);

        Missing::query()->findOrFail($this->id($request))->delete();

        return new EmptyResponse(204);
    }
}
