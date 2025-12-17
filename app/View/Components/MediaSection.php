<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MediaSection extends Component
{

    public string $mediaTitle;
    public string $mediaDescription;

    public function __construct(public $media)
    {

        $this->mediaTitle = __('Media Services');
        $this->mediaDescription = __('Welcome to Our Media Services');
    }
    public function render(): View|Closure|string
    {
        return view('components.home.media-section', [
            'mediaTitle' => $this->mediaTitle,
            'mediaDescription' => $this->mediaDescription,
        ]);
    }
}
