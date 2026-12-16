<?php

namespace App\Tools;

use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Reads the tool and category definitions from config/tools.php.
 */
class ToolRegistry
{
    /** @var Collection<string, ToolCategory> */
    private Collection $categories;

    /** @var Collection<string, Tool> */
    private Collection $tools;

    /**
     * @param  array{categories: array<string, array{icon: string, color?: string}>, tools: array<string, array<string, mixed>>}  $config
     */
    public function __construct(array $config)
    {
        $this->categories = collect($config['categories'])
            ->map(fn (array $category, string $slug): ToolCategory => new ToolCategory($slug, $category['icon'], $category['color'] ?? 'zinc'));

        $this->tools = collect($config['tools'])
            ->map(fn (array $definition, string $slug): Tool => Tool::fromConfig($slug, $definition)); // @phpstan-ignore argument.type

        $this->tools->each(function (Tool $tool): void {
            if (! $this->categories->has($tool->category)) {
                throw new InvalidArgumentException("Tool [{$tool->slug}] uses unknown category [{$tool->category}].");
            }
        });
    }

    /**
     * @return Collection<string, Tool>
     */
    public function tools(): Collection
    {
        return $this->tools;
    }

    /**
     * @return Collection<string, ToolCategory>
     */
    public function categories(): Collection
    {
        return $this->categories;
    }

    public function find(string $slug): ?Tool
    {
        return $this->tools->get($slug);
    }

    public function findCategory(string $slug): ?ToolCategory
    {
        return $this->categories->get($slug);
    }

    /**
     * @return Collection<string, Tool>
     */
    public function inCategory(string $category): Collection
    {
        return $this->tools->filter(fn (Tool $tool): bool => $tool->category === $category);
    }

    /**
     * Other tools from the same category, then from other categories.
     *
     * @return Collection<string, Tool>
     */
    public function related(Tool $tool, int $limit = 6): Collection
    {
        $others = $this->tools->reject(fn (Tool $other): bool => $other->slug === $tool->slug);

        return $others
            ->sortBy(fn (Tool $other): int => $other->category === $tool->category ? 0 : 1)
            ->take($limit);
    }
}
