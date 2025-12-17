<?php

namespace App\Enum;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;

enum FavouriteType : string {

    case USER = 'user';

    public static function getMorphs() {
        return [
            self::USER->value => User::class
        ];
    }

    public static function buildMorph() {
        Relation::morphMap(self::getMorphs());
    }
}
