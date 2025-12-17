<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Gallaries extends Component
{

    public function __construct(public $images) {}

    public function render(): View|Closure|string
    {
        return view('components.ExperienceDetails.gallaries');
    }
}
