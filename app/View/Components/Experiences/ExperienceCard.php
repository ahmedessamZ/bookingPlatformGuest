<?php

namespace App\View\Components\Experiences;

use App\Models\Experience;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ExperienceCard extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $experience)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.experiences.experience-card');
    }
}
