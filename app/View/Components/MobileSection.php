<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MobileSection extends Component
{
    public string $mobileTitle;
    public string $mobileDescription;
    public function __construct()
    {

        $this->mobileTitle = __('Booking App');
        $this->mobileDescription = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et.'; // الوصف النصي
    }

    public function render(): View|Closure|string
    {
        return view('components.home.mobile-section');
    }
}
