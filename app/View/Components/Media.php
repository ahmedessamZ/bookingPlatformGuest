<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Media extends Component
{
    public $mediaData;

    public function __construct()
    {

        $this->mediaData = [
            'header' => [
                'title' => 'Our Media Moment',
                'description' => 'booking in The News Lorem ipsum dolor sit amet consectetur. Vitae in adipiscing magna tortor amet velit leo vel!',
            ],
            'videos' => [
                [
                    'src' => 'images/video1.webp',
                    'date' => '14 May 2023',
                    'title' => 'booking in The News',
                    'description' => 'Lorem ipsum dolor sit amet consectetur. Iuctus sapien Phoncus sit non dapibus et sapien ut fermentum. Arci gravida rhoncus ipsum blandit.',
                    'channel' => 'images/mbc.webp',
                    'video_url' => 'https://www.youtube.com/embed/wnFPuAXN47s',
                ],
                [
                    'src' => 'images/video2.webp',
                    'date' => '30 Jun 2023',
                    'title' => 'Lorem ipsum dolor sit amet consectetur. Vitae in adipiscing magna tortor amet velit leo vel.',
                    'description' => 'Lorem ipsum dolor sit amet consectetur. Nibh commodo ac nulla lectus consectetur vel. Turpis in sed.',
                    'channel' => 'images/akthar.webp',
                    'video_url' => 'https://www.youtube.com/embed/wnFPuAXN47s',
                ],
                [
                    'src' => 'images/video3.webp',
                    'date' => '12 May 2023',
                    'title' => 'Lorem ipsum dolor sit amet consectetur. Vitae in adipiscing magna tortor amet velit leo vel.',
                    'description' => 'Lorem ipsum dolor sit amet consectetur. Luctus sapien rhoncus id justo dignissim et sapien ut fermentum. Erat pharetra rhoncus aenean.',
                    'channel' => 'images/akthar.webp',
                    'video_url' => 'https://www.youtube.com/embed/wnFPuAXN47s',
                ]
            ],
            'latest_news' => [
                [
                    'date' => 'News',
                    'description' => 'Lorem ipsum dolor sit amet consectetur. Eu consectetur aliquam pulvinar elit odio tortor non...',
                ],
                [
                    'date' => 'News',
                    'description' => 'Lorem ipsum dolor sit amet consectetur. Eu consectetur aliquam pulvinar elit odio tortor non...',
                ],
                [
                    'date' => 'News',
                    'description' => 'Lorem ipsum dolor sit amet consectetur. Eu consectetur aliquam pulvinar elit odio tortor non...',
                ],
            ],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.MediaPage.media', [
            'headerTitle' => $this->mediaData['header']['title'],
            'headerDescription' => $this->mediaData['header']['description'],
            'videoData' => $this->mediaData['videos'],
            'latestNews' => $this->mediaData['latest_news'],
        ]);
    }
}
