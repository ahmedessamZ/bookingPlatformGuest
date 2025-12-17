<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Checkout extends Component
{

    public function __construct(public $experience, public $experienceDates) {}

    public function render(): View|Closure|string
    {
        return view('components.general.checkout');
    }
}
