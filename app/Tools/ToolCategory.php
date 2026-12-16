<?php

namespace App\Tools;

/**
 * A group of tools shown on the home page and its own hub page.
 */
final readonly class ToolCategory
{
    public function __construct(
        public string $slug,
        public string $icon,
        public string $color = 'zinc',
    ) {}

    public function name(): string
    {
        return __("tool-categories.{$this->slug}.name");
    }

    public function description(): string
    {
        return __("tool-categories.{$this->slug}.description");
    }
}
