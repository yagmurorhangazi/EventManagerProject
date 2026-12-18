<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;

class AttendeeCsvExporter
{
    /** Excel, BOM olmadan Türkçe karakterleri bozuk gösterir. */
    private const string UTF8_BOM = "\xEF\xBB\xBF";

    /** Türkçe Excel sütunları virgülle değil noktalı virgülle ayırır. */
    private const string DELIMITER = ';';

    private const string DATE_FORMAT = 'd.m.Y H:i';

    private const int CHUNK_SIZE = 500;

    /**
     * Satırları parça parça okuyup yazar; büyük etkinliklerde liste belleğe toplanmaz.
     *
     * @param  resource  $stream
     */
    public function write(Event $event, $stream): void
    {
        fwrite($stream, self::UTF8_BOM);

        $this->writeRow($stream, [
            __('validation.attributes.name'),
            __('validation.attributes.email'),
            __('attendees.registered_at'),
        ]);

        $event->activeRegistrations()
            ->with('user')
            ->lazyById(self::CHUNK_SIZE)
            ->each(fn (Registration $registration) => $this->writeRow($stream, [
                $registration->user->name,
                $registration->user->email,
                $registration->registeredAt()->format(self::DATE_FORMAT),
            ]));
    }

    /**
     * @param  resource  $stream
     * @param  list<string>  $cells
     */
    private function writeRow($stream, array $cells): void
    {
        fputcsv($stream, array_map($this->neutralizeFormula(...), $cells), self::DELIMITER, escape: '');
    }

    /** "=" gibi karakterlerle başlayan bir ad, dosyayı açan kişinin bilgisayarında formül olarak çalışmasın. */
    private function neutralizeFormula(string $cell): string
    {
        return preg_match('/^[=+\-@\t\r\n]/', $cell) === 1 ? "'{$cell}" : $cell;
    }
}
