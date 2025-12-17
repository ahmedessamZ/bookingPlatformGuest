<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Testimonials extends Component
{
    public string $testimonialsTitle;
    public string $testimonialsDescription;

    /**
     * Create a new component instance.
     */
    public function __construct(public array $testimonials)
    {
        $this->testimonialsTitle = __('Good news from far away');
        $this->testimonialsDescription = __("Let's see what people think of his home");
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.general.testimonials', []);
    }
}
