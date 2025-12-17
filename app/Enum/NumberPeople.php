<?php

namespace App\Enum;

enum NumberPeople: int
{
    case SOLO = 1;
    case COUPLE = 2;
    case SMALL_GROUP_FROM = 3;
    case SMALL_GROUP_TO = 5;
    case MEDIUM_GROUP_FROM = 6;
    case MEDIUM_GROUP_TO = 10;
    case LARGE_GROUP = 11;
}
