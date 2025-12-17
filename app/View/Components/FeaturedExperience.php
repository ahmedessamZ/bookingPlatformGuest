<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FeaturedExperience extends Component
{
    public string $featuredTitle;
    public string $featuredDescription;

    public function __construct(public $categories, public $selectedFilterCategories)
    {
        $this->featuredTitle = __('Explore by Categories');
        $this->featuredDescription = __('Popular places to experience that Booking recommends for you');
    }

    public function render(): View|Closure|string
    {
        return view('components.home.featured-experience', []);
    }
}