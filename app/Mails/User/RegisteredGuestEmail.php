<?php

namespace App\Mails\User;

use App\Models\Experience;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class RegisteredGuestEmail extends Mailable
{
    use  SerializesModels;

    public $user;

    /**
     * Create a new message instance.
     *
     * @param mixed $user
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(): RegisteredGuestEmail
    {
        $random_top_rated_experience1 = Experience::select([
            'ratables.rate',
            'experiences.*',
            'title_' . LaravelLocalization::getCurrentLocale() . ' as title',
            'slug_' . LaravelLocalization::getCurrentLocale() . ' as slug',
            'description_' . LaravelLocalization::getCurrentLocale() . ' as description'
        ])
            ->distinct('experiences.id')
            ->Active()
            ->with(['reviews', 'gallery', 'city'])
            ->leftJoin('ratables', 'ratables.ratable_id', '=', 'experiences.id')
            ->where('ratables.rate', '>=', 4)
            ->inRandomOrder()
            ->first();

        $random_top_rated_experience2 = Experience::select([
            'ratables.rate',
            'experiences.*',
            'title_' . LaravelLocalization::getCurrentLocale() . ' as title',
            'slug_' . LaravelLocalization::getCurrentLocale() . ' as slug',
            'description_' . LaravelLocalization::getCurrentLocale() . ' as description'
        ])
            ->distinct('experiences.id')
            ->Active()
            ->with(['reviews', 'gallery', 'city'])
            ->leftJoin('ratables', 'ratables.ratable_id', '=', 'experiences.id')
            ->where('ratables.rate', '>=', 4)
            ->where('experiences.id', '!=', $random_top_rated_experience1->id)
            ->inRandomOrder()
            ->first();


        return $this->subject('Welcome Dear Guest')->view('mails.user.registered_guest_email')->with(['random_top_rated_experience1' => $random_top_rated_experience1 ,'random_top_rated_experience2' => $random_top_rated_experience2 ]);
    }
}
