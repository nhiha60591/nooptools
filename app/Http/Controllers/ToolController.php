<?php

namespace App\Http\Controllers;

use App\Support\LocalizedUrls;
use App\Tools\ToolRegistry;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function __construct(private ToolRegistry $registry) {}

    public function show(string $tool): View
    {
        $definition = $this->registry->find($tool);

        abort_if($definition === null, 404);

        return view('tools.show', [
            'tool' => $definition,
            'category' => $this->registry->findCategory($definition->category),
            'related' => $this->registry->related($definition),
            'alternates' => LocalizedUrls::for('tools.show', ['tool' => $tool]),
        ]);
    }
}
