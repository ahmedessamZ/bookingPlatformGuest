<?php

namespace App\View\Components\Forms\Inputs;

use App\Models\Country as CountryModel;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Country extends Component
{
    public $countries;

    /**
     * Create a new component instance.
     */
    public function __construct(public $selectedCountry = null)
    {
        $this->countries = CountryModel::active()->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.forms.inputs.country');
    }
}
