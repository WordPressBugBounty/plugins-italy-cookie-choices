<?php

declare (strict_types=1);
namespace ItalyCookieChoices\Vendor;

use ItalyCookieChoices\Vendor\Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use ItalyCookieChoices\Vendor\Rector\Config\RectorConfig;
use ItalyCookieChoices\Vendor\Rector\Set\ValueObject\LevelSetList;
return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->paths([__DIR__ . '/src']);
    // register a single rule
    //	$rectorConfig->rule(InlineConstructorDefaultToPropertyRector::class);
    // define sets of rules
    $rectorConfig->sets([LevelSetList::UP_TO_PHP_74]);
};
