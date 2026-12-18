<?php

namespace App\Enums;

/** label() metodu olan enum'ları seçim kutusu seçeneklerine çevirir. */
trait HasOptions
{
    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn (self $case): string => $case->label(), self::cases()),
        );
    }
}
