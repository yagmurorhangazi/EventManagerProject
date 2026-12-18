<?php

namespace App\Enums;

enum UserRole: string
{
    use HasOptions;

    case Admin = 'admin';
    case Organizer = 'organizer';
    case Attendee = 'attendee';

    public function label(): string
    {
        return __("enums.user_role.{$this->value}");
    }
}
