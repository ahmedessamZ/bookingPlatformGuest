<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankInformation extends Model
{
    protected $table = "bank_information";

    protected $fillable = ['user_id', 'account_number', 'holder_name', 'bank_name', 'bank_name', 'iban'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
