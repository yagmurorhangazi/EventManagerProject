<?php

namespace App\Enums;

enum UserRole: string
{
    use HasOptions;

    case Admin = 'admin';
    case Organizer = 'organizer';
    case Attendee = 'attendee';

    /**
     * Üye olurken seçilebilen roller. Yöneticiliği yalnızca başka bir yönetici verebilir.
     *
     * @return list<self>
     */
    public static function availableAtSignup(): array
    {
        return [self::Attendee, self::Organizer];
    }

    public function label(): string
    {
        return __("enums.user_role.{$this->value}");
    }
}
