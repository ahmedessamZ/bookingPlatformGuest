<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Hero extends Component
{
    public $sliders;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        // TODO; move to repository
        $this->sliders = \App\Models\Slider::where('activation', 1)
            ->orderBy('sort', 'asc')
            ->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.home.hero');
    }
}
