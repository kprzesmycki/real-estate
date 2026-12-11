<?php

namespace App\Enums;

enum UserStatus: string
{
    case New = 'new';
    case Watched = 'watched';
    case Rejected = 'rejected';
    case Viewed = 'viewed';
}
