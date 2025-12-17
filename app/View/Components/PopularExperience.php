<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PopularExperience extends Component
{
    public string $sectionTitle;
    public string $sectionDescription;

    /**
     * Create a new component instance.
     */
    public function __construct(public $experiences)
    {
        $this->sectionTitle = __('Popular Experiences');
        $this->sectionDescription = __('Popular places to experience that Booking recommends for you');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.home.popular-experience');
    }
}
