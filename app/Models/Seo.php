<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    protected $fillable = ['id', 'type','meta_title','meta_desc','meta_key','html_code', 'html_code_ar', 'meta_title_ar', 'meta_desc_ar'];

}
