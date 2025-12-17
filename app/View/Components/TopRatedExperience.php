<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TopRatedExperience extends Component
{
    public string $sectionTitle;
    public string $sectionDescription;
    /**
     * Create a new component instance.
     */
    public function __construct(public $experiences)
    {
        $this->sectionTitle = __('Top Rated Experiences');
        $this->sectionDescription = __('Discover our highest-rated stays and experiences loved by guests');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.home.top-rated');
    }
}
