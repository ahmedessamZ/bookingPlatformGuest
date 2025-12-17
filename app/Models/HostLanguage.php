<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class HostLanguage extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'host_languages';
    protected $primaryKey = 'id';
    public $timestamps = true;
    protected $fillable = ['user_id', 'language_name_en', 'language_name_ar', 'proficiency_level'];

}
