<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Lang;

/*
| English is the source language. Every other supported locale must define
| the same tool and category keys, so no page silently falls back to English.
*/

/** Datasets are built before the application boots, so the config file is read directly. */
dataset('translated locales', fn (): array => array_values(array_diff(
    array_keys((require dirname(__DIR__, 2).'/config/app.php')['supported_locales']),
    ['en'],
)));

it('translates every tool and category key that English defines', function (string $locale) {
    foreach (['tools', 'tool-categories'] as $group) {
        $englishKeys = array_keys(array_filter(
            Arr::dot(Lang::get($group, [], 'en')),
            fn (mixed $value): bool => $value !== [],
        ));

        $missing = array_values(array_filter(
            $englishKeys,
            fn (string $key): bool => ! Lang::hasForLocale("{$group}.{$key}", $locale),
        ));

        expect($missing)->toBe([], "Missing {$locale} translations in {$group}");
    }
})->with('translated locales');

it('defines English content for every registered tool and category', function () {
    foreach (array_keys(config('tools.tools')) as $slug) {
        foreach (['name', 'title', 'description'] as $field) {
            expect(Lang::hasForLocale("tools.{$slug}.{$field}", 'en'))->toBeTrue("Missing tools.{$slug}.{$field}");
        }
    }

    foreach (array_keys(config('tools.categories')) as $slug) {
        expect(Lang::hasForLocale("tool-categories.{$slug}.name", 'en'))->toBeTrue("Missing tool-categories.{$slug}.name");
    }
});

it('labels every tool option', function () {
    $options = collect(config('tools.tools'))->flatMap(fn (array $tool): array => array_keys($tool['options'] ?? []))->unique();

    foreach (array_keys(config('app.supported_locales')) as $locale) {
        foreach ($options as $option) {
            expect(Lang::hasForLocale("tool-options.{$option}", $locale))->toBeTrue("Missing {$locale} label for option [{$option}]");
        }
    }
});

it('gives a tool with page content a content view in every supported locale', function () {
    foreach (glob(resource_path('views/tools/content/*'), GLOB_ONLYDIR) as $directory) {
        $slug = basename($directory);

        expect(config("tools.tools.{$slug}"))->not->toBeNull("Content views exist for unknown tool [{$slug}]");

        foreach (array_keys(config('app.supported_locales')) as $locale) {
            expect("{$directory}/{$locale}.blade.php")->toBeFile("Missing {$locale} content view for [{$slug}]");
        }
    }
});

it('gives every company page a content view in every supported locale', function () {
    foreach (['about', 'contact', 'privacy', 'terms'] as $page) {
        foreach (array_keys(config('app.supported_locales')) as $locale) {
            expect(resource_path("views/site/pages/{$page}/{$locale}.blade.php"))->toBeFile("Missing {$locale} content view for the [{$page}] page");
        }
    }
});
