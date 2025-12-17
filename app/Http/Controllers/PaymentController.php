<?php

namespace App\Http\Controllers;

class PaymentController
{
    public function getErrorPage()
    {
        return view('pages.payment.error');
    }

    public function getSuccessPage()
    {   
        return view('pages.payment.success');
    }
}
