<?php

namespace App\Enum;

enum RoleEnum: string
{
    case Admin = 'Admin';
    case Member = 'Member';
    case Staff = 'Staff';
}
