<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BookSection extends Component
{
    public $title;
    public $host;
    public $location;
    public $description;
    public $stayDescription;
    public $guestLimit;
    public $price;
    public $dinnerImage;
    public $guestImage;
    public $timeImage;
    public $indoorImage;
    public $farmImage;
    public $mealType;
    public $duration;
    public $locationType;
    public $environment;
    public $items;
    public $pricePerGuest;
    public $stayPricePerGuest;
    public $stayItems;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->title = 'Experience and stay example internal page with long title that has more than 14 words';
        $this->host = 'خالد المطيري';
        $this->location = 'Riyadh';
        $this->description = 'Enjoy a unique desert trip in the heart of the Saudi desert, marvel at the
        breathtaking
        landscapes and the cliffs of the Tuwaiq mountains, especially at sunset. This is a
        wilderness area without services, where I will prepare the place and offer
        traditional
        Saudi
        hospitality, including Saudi coffee, tea served with nuts, biscuits, sweets, and
        water,
        adding an
        authentic touch to the experience.
        hospitality, including Saudi coffee, tea served with nuts, biscuits, sweets, and
        water,
        adding an
        authentic touch to the experience.
        hospitality, including Saudi coffee, tea served with nuts, biscuits, sweets, and
        water,
        adding an
        authentic touch to the experience.';
        $this->stayDescription = 'Enjoy a unique desert trip in the heart of the Saudi desert, marvel at the
        breathtaking
        landscapes and the cliffs of the Tuwaiq mountains, especially at sunset. This is a
        wilderness area without services, where I will prepare the place and offer
        traditional
        Saudi
        hospitality, including Saudi coffee, tea served with nuts, biscuits, sweets, and
        water,
        adding an
        authentic touch to the experience.
        hospitality, including Saudi coffee, tea served with nuts, biscuits, sweets, and
        water,
        adding an
        authentic touch to the experience.
        hospitality, including Saudi coffee, tea served with nuts, biscuits, sweets, and
        water,
        adding an
        authentic touch to the experience.';
        $this->guestLimit = '12 Guests Maximum';
        $this->pricePerGuest = '370 SAR';
        $this->stayPricePerGuest = '377 SAR';

        // Adding new variables for dynamic content
        $this->dinnerImage = asset('images/dinner.svg');
        $this->guestImage = asset('images/guest.svg');
        $this->timeImage = asset('images/time.svg');
        $this->indoorImage = asset('images/indoor.svg');
        $this->farmImage = asset('images/farm2.svg');
        $this->mealType = 'Dinner, Lunch';
        $this->duration = 'Full Day';
        $this->locationType = 'Indoor/Outdoor';
        $this->environment = 'Farm';

        $this->items = [
            ['image' => $this->dinnerImage, 'text' => 'Dinner, Lunch'],
            ['image' => $this->guestImage, 'text' => '12 Guests Maximum'],
            ['image' => $this->timeImage, 'text' => 'Full Day'],
            ['image' => $this->indoorImage, 'text' => 'Indoor/Outdoor'],
            ['image' => $this->farmImage, 'text' => 'Farm'],
        ];
        $this->stayItems = [
            ['image' => $this->dinnerImage, 'text' => 'Dinner, Lunch'],
            ['image' => $this->guestImage, 'text' => '12 Guests Maximum'],
            ['image' => $this->timeImage, 'text' => 'Full Day'],
            ['image' => $this->indoorImage, 'text' => 'Indoor/Outdoor'],
            ['image' => $this->farmImage, 'text' => 'Farm'],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.ExperienceDetails.book-section');
    }
}
