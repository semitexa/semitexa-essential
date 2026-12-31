<?php

declare(strict_types=1);

namespace App\Modules\Welcome\Application\Handler\PayloadHandler;

use App\Modules\Welcome\Application\Payload\Request\WelcomePayload;
use App\Modules\Welcome\Application\Resource\Response\WelcomeResource;
use Semitexa\Core\Attribute\AsPayloadHandler;
use Semitexa\Core\Contract\TypedHandlerInterface;

#[AsPayloadHandler(payload: WelcomePayload::class, resource: WelcomeResource::class)]
final class WelcomeHandler implements TypedHandlerInterface
{
    public function handle(WelcomePayload $_payload, WelcomeResource $resource): WelcomeResource
    {
        return $resource->withPhpVersion(PHP_VERSION);
    }
}
