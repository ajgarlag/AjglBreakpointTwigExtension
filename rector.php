<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withPhpSets()
    ->withComposerBased(symfony: true, twig: true, phpunit: true)
    ->withPreparedSets(typeDeclarations: true, deadCode: true, codeQuality: true)
    ->withSkip([SafeDeclareStrictTypesRector::class])
;
