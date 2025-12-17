<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TabsFilter extends Component
{

    public function __construct(public $selectedFilterCategories)
    {
    }

    public function render(): View|Closure|string
    {
        return view('components.general.tabs-filter');
    }
}
