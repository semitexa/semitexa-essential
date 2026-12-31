<?php

declare(strict_types=1);

namespace Semitexa\Essential;

use Semitexa\Core\Attribute\Capability;

/**
 * What this package offers, for the capability catalog, which reads it by this path from the
 * workspace checkout. A project's src/ is its own: .gitattributes keeps the file out of the
 * archive a new project is made from.
 *
 * Nothing reads this at runtime.
 */
#[Capability(
    id: 'dist.essential',
    summary: 'The light distribution: a project skeleton with only the packages a site needs to answer, on SQLite and Redis.',
    useWhen: 'Starting a small site, and many of them have to fit on one server. Growing into dist.ultimate is adding packages, and MySQL if it is needed.',
    avoidWhen: 'The project needs the admin components of platform-ui, the assistant or the OS from its first day — start from dist.ultimate.',
    replaces: [
        'starting from the full distribution and removing packages one by one',
    ],
)]
final class Capabilities
{
}
