<?php

declare(strict_types=1);

/**
 * PHPStan bootstrap, named in phpstan.neon's `bootstrapFiles`.
 *
 * Local modules (`src/modules/<Name>/src`) get their PSR-4 mappings in a build
 * phase of the runtime, which PHPStan never runs. Without this file it takes
 * every class of your modules for an unknown one.
 */

\Semitexa\Core\Boot\LocalModuleAutoloadRegistrar::register();
