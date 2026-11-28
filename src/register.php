<?php

declare(strict_types=1);

// addDependentSelectBox() and addDependentMultiSelectBox() are registered by installing the package
// (composer autoload "files"), so that no project has to call registerControls() in its bootstrap.
// Calling it again is harmless.
NasExt\Forms\DependentExtension::registerControls();
