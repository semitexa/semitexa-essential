<?php

declare(strict_types=1);

namespace App\Tests\Unit\Welcome;

use App\Modules\Welcome\Application\Handler\PayloadHandler\WelcomeHandler;
use App\Modules\Welcome\Application\Payload\Request\WelcomePayload;
use App\Modules\Welcome\Application\Resource\Response\WelcomeResource;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Semitexa\Core\Attribute\AsPublicPayload;

final class WelcomePageTest extends TestCase
{
    #[Test]
    public function the_first_page_is_public_and_answers_at_the_root(): void
    {
        $route = (new \ReflectionClass(WelcomePayload::class))->getAttributes(AsPublicPayload::class);

        self::assertCount(1, $route);
        self::assertSame('/', $route[0]->getArguments()['path']);
        self::assertSame(WelcomeResource::class, $route[0]->getArguments()['responseWith']);
    }

    #[Test]
    public function the_handler_gives_the_page_what_it_shows(): void
    {
        $resource = (new WelcomeHandler())->handle(new WelcomePayload(), new WelcomeResource());

        self::assertSame(PHP_VERSION, $resource->getRenderContext()['phpVersion'] ?? null);
    }
}
