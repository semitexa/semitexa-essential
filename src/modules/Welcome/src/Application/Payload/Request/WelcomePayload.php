<?php

declare(strict_types=1);

namespace App\Modules\Welcome\Application\Payload\Request;

use App\Modules\Welcome\Application\Resource\Response\WelcomeResource;
use Semitexa\Core\Attribute\AsPublicPayload;

#[AsPublicPayload(
    path: '/',
    methods: ['GET'],
    responseWith: WelcomeResource::class,
)]
class WelcomePayload
{
}
