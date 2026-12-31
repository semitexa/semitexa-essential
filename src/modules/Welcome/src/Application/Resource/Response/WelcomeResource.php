<?php

declare(strict_types=1);

namespace App\Modules\Welcome\Application\Resource\Response;

use Semitexa\Core\Attribute\AsResource;
use Semitexa\Core\Contract\ResourceInterface;
use Semitexa\Ssr\Application\Service\Http\Response\HtmlResponse;

#[AsResource(handle: 'welcome', template: '@project-layouts-Welcome/welcome.html.twig')]
class WelcomeResource extends HtmlResponse implements ResourceInterface
{
    public function withPhpVersion(string $version): self
    {
        return $this->with('phpVersion', $version);
    }
}
