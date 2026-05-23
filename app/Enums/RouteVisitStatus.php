<?php

namespace App\Enums;

enum RouteVisitStatus: string
{
    case Pending = 'pending';
    case Visited = 'visited';
    case NotAttended = 'not_attended';
}
