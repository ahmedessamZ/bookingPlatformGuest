<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Categories extends Component
{
    public string $exploreTitle;
    public string $exploreDescription;

    public function __construct(public array $categories)
    {
        $this->exploreTitle  = __('Explore by types of Experiences');
        $this->exploreDescription = __('Explore houses based on 10 types of experiences');
    }

    public function render(): View|Closure|string
    {
        return view('components.home.categories', [
            'exploreTitle' => $this->exploreTitle,
            'exploreDescription' => $this->exploreDescription,
        ]);
    }
}
