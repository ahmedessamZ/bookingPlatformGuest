<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Map extends Component
{
    public function __construct(public $experience) {}

    public function render(): View|Closure|string
    {
        return view('components.ExperienceDetails.map');
    }
}
