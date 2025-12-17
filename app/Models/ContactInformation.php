<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInformation extends Setting
{
    protected $table = 'settings';

    protected static function booted()
    {
        static::addGlobalScope('contact_information', function ($query) {
            $query
                ->where('key', 'contact_number')
                ->orWhere('key', 'contact_address')
                ->orWhere('key', 'whatsapp_number')
                ->orWhere('key', 'location')
            ->orWhere('key', 'contact_email');
        });
    }
}
