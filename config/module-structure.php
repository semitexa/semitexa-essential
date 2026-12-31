<?php

declare(strict_types=1);

/**
 * Local module-structure extension for `packages/semitexa-essential`, as semitexa-ultimate has one.
 *
 * The package is a project skeleton (composer `type: "project"`): its `src/` is the `src/` of a new
 * project, so it holds `modules/` and `registry/`. The modules are checked where they live, in the
 * project made from the skeleton. Kept out of that project by .gitattributes.
 */

use Semitexa\Dev\Application\Service\Ai\Verify\Structure\LocalModuleStructureExtension;
use Semitexa\Dev\Application\Service\Ai\Verify\Structure\ModuleStructureRule;

return new LocalModuleStructureExtension(
    package: 'essential',
    topLevelDirectories: ['modules', 'registry'],
    pathRules: [
        'modules' => new ModuleStructureRule(
            path: 'modules',
            mode: ModuleStructureRule::MODE_OPAQUE_INTERNAL,
            opaqueOwner: 'essential',
            opaqueReason: "The new project's own modules (Welcome/), checked at src/modules/ of that project.",
            opaqueTodo: 'No follow-up planned: the skeleton\'s payload by design.',
            rationale: 'semitexa-essential only: a project skeleton, PSR-4 maps App\\ to src/.',
        ),
        'registry' => new ModuleStructureRule(
            path: 'registry',
            mode: ModuleStructureRule::MODE_OPAQUE_INTERNAL,
            opaqueOwner: 'essential',
            opaqueReason: 'PSR-4 target of App\\Registry\\ in the new project; a placeholder here.',
            opaqueTodo: 'No follow-up planned: the skeleton\'s payload by design.',
            rationale: 'semitexa-essential only: a project skeleton, PSR-4 maps App\\Registry\\ to src/registry/.',
        ),
    ],
    reason: "semitexa-essential is a project skeleton (composer type=project): its src/ is the new project's src/.",
);
