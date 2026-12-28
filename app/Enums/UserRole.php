<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'Super Admin';
    case Admin = 'Admin';
    case Teacher = 'Teacher';
    case Student = 'Student';
    case Guardian = 'Guardian / Parent';
    case Accountant = 'Accountant';
}
