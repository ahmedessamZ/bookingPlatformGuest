<?php

namespace App\View\Components;

use Illuminate\View\Component;

class MailLayout extends Component
{
    public function __construct()
    {
    }

    public function render()
    {
        return view('mails.components.mail-layout');
    }
}
