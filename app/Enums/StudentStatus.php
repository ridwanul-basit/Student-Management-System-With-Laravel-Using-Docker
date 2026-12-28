<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
    case Graduated = 'graduated';
    case Transferred = 'transferred';
}
