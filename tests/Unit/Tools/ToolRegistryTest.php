<?php

use App\Tools\ToolRegistry;

function registryWith(array $tools): ToolRegistry
{
    return new ToolRegistry([
        'categories' => ['formatters' => ['icon' => 'code-bracket'], 'encoders' => ['icon' => 'lock-closed']],
        'tools' => $tools,
    ]);
}

it('rejects a tool that uses an unknown category', function () {
    registryWith(['json' => ['category' => 'missing']]);
})->throws(InvalidArgumentException::class, 'Tool [json] uses unknown category [missing].');

it('lists related tools from the same category first and excludes the tool itself', function () {
    $registry = registryWith([
        'base64' => ['category' => 'encoders'],
        'json' => ['category' => 'formatters'],
        'xml' => ['category' => 'formatters'],
        'sql' => ['category' => 'formatters'],
    ]);

    $related = $registry->related($registry->find('json'), limit: 2);

    expect($related->keys()->all())->toBe(['xml', 'sql']);
});

it('returns only the tools in the requested category', function () {
    $registry = registryWith([
        'base64' => ['category' => 'encoders'],
        'json' => ['category' => 'formatters'],
    ]);

    expect($registry->inCategory('encoders')->keys()->all())->toBe(['base64']);
});

it('applies defaults for optional tool settings', function () {
    $tool = registryWith(['uuid' => ['category' => 'formatters', 'input' => false]])->find('uuid');

    expect($tool->hasInput)->toBeFalse()
        ->and($tool->isSwappable)->toBeFalse()
        ->and($tool->options)->toBe([])
        ->and($tool->defaultOptions())->toBe([]);
});
