<?php

namespace App\View\Components\Layout;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Footer extends Component
{
    public $logo;

    public $helpLinks;

    public $quickLinks;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->helpLinks = [
            [
                'name' => __('Terms & Conditions'),
                'url' => url('/terms-of-use')
            ],
            [
                'name' => __('Privacy Policy'),
                'url' => url('/privacy-policy')
            ],
            [
                'name' => __('faq'),
                'url' => url('/faq')
            ],
        ];

        $this->quickLinks = [
            [
                'name' => __('Contact Us'),
                'url' => url('/contact-us')
            ],
            [
                'name' => __('About Us'),
                'url' => url('/about-us')
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout.footer', [
            'logo' => $this->logo,
            'helpLinks' => $this->helpLinks,
            'quickLinks' => $this->quickLinks,
        ]);
    }
}
