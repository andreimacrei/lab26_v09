<?php
declare(strict_types=1);

namespace SpalatorieCovoare;

return (new \PhpCsFixer\Config())->setRules([
    '@PER-CS' => true,
    'ordered_imports' => ['sort_algorithm' => 'alpha'],
])->setFinder(\PhpCsFixer\Finder::create()->in([__DIR__ . '/src', __DIR__ . '/tests']));
