<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Promoted = 'promoted';
    case Withdrawn = 'withdrawn';
}
