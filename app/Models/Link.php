<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasUuids;
    protected  $fillable = ['id','name','url','icon','sort','activation','craeted_at','updated_at'];
}
