<?php

declare(strict_types=1);

use Rector\Arguments\Rector\ClassMethod\ArgumentAdderRector;
use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Rector\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector;
use Rector\CodeQuality\Rector\If_\SimplifyIfReturnBoolRector;
use Rector\CodingStyle\Rector\Assign\SplitDoubleAssignRector;
use Rector\CodingStyle\Rector\Catch_\CatchExceptionNameMatchingTypeRector;
use Rector\CodingStyle\Rector\ClassLike\NewlineBetweenClassLikeStmtsRector;
use Rector\CodingStyle\Rector\ClassMethod\NewlineBeforeNewAssignSetRector;
use Rector\Config\RectorConfig;
use Rector\Php84\Rector\Foreach_\ForeachToArrayAnyRector;
use Rector\Php84\Rector\Foreach_\ForeachToArrayFindKeyRector;
use Rector\Php84\Rector\Foreach_\ForeachToArrayAllRector;
use Rector\Php84\Rector\Foreach_\ForeachToArrayFindRector;
use Rector\Php84\Rector\MethodCall\NewMethodCallWithoutParenthesesRector;
use Rector\Php84\Rector\FuncCall\AddEscapeArgumentRector;
use Rector\PHPUnit\CodeQuality\Rector\Class_\AddSeeTestAnnotationRector;
use Rector\PHPUnit\CodeQuality\Rector\MethodCall\AssertEmptyNullableObjectToAssertInstanceofRector;
use Rector\Privatization\Rector\Class_\FinalizeTestCaseClassRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/Player',
    ])
    ->withCache(
        cacheDirectory: __DIR__.'/var/cache/rector',
        cacheClass: FileCacheStorage::class,
    )
    ->withImportNames(
        importNames: true,
        importDocBlockNames: true,
        importShortClasses: false, // do not enable, it changes `\Datetime` (and co.) into `use` statement
        removeUnusedImports: false, // do not enable, it removed imports that are used in comments
    )
    ->withPhpSets(php84: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
        naming: false, // do not enable, it changes variable name and break auto-wiring
        carbon: false, // do not enable, it replaces time functions with \Carbon lib
        rectorPreset: true,
        phpunitCodeQuality: true,
        doctrineCodeQuality: true,
        symfonyCodeQuality: true,
        symfonyConfigs: false, // do not enable, it changes variable name and break auto-wiring
    )
    ->withAttributesSets(
        symfony: true,
        doctrine: true,
        mongoDb: false, // do not enable, we don't use mongoDb
        gedmo: false, // do not enable, we don't use gedmo
        phpunit: true,
        fosRest: false, // do not enable, we don't use fosRest
        jms: false, // do not enable, we don't use jms
        sensiolabs: false, // do not enable, we don't use sensiolabs
        behat: false, // do not enable, we don't use behat
    )
    ->withComposerBased(
        twig: true,
        doctrine: true,
        phpunit: true,
        symfony: true,
    )
    ->withSkip([
        // injected by php84 preset
        NewMethodCallWithoutParenthesesRector::class,
        ForeachToArrayAnyRector::class,
        ForeachToArrayFindKeyRector::class,
        ForeachToArrayAllRector::class,
        ForeachToArrayFindRector::class,
        AddEscapeArgumentRector::class,

        // injected by codeQuality preset
        SimplifyIfReturnBoolRector::class,
        ExplicitNullableObjectInstanceRector::class,

        // injected by codingStyle preset
        CatchExceptionNameMatchingTypeRector::class,
        NewlineBeforeNewAssignSetRector::class,
        SplitDoubleAssignRector::class,
        NewlineBetweenClassLikeStmtsRector::class,

        // injected by rectorPreset preset
        FinalizeTestCaseClassRector::class,
        AddSeeTestAnnotationRector::class,

        // injected by phpunitCodeQuality preset
        AssertEmptyNullableObjectToAssertInstanceofRector::class,

        // injected by symfony sets
        ArgumentAdderRector::class, // re-prints already present `T|null` params as `?T`, conflicting with php-cs-fixer nullable_type_declaration
    ]);
