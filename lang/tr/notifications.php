<?php

// E-posta metinleri. Satırlar Markdown olarak işlenir: **kalın**.
return [
    'when' => '**Ne zaman:** :date',
    'where' => '**Nerede:** :venue, :address',
    'view_event' => 'Etkinliği gör',
    'browse_events' => 'Diğer etkinliklere göz at',
    'apply_again' => 'Yeniden başvur',

    'registration_confirmed' => [
        'subject' => 'Kaydın alındı: :event',
        'intro' => '**:event** etkinliğine kaydın alındı.',
        'outro' => 'Gelemeyeceksen etkinlik sayfasından kaydını iptal et, yerin başka birine açılsın.',
    ],

    'registration_cancelled' => [
        'subject' => 'Kaydın iptal edildi: :event',
        'intro' => '**:event** etkinliğindeki kaydını iptal ettik.',
        'outro' => 'Fikrini değiştirirsen kontenjan dolmadan yeniden kayıt olabilirsin.',
    ],

    'event_cancelled' => [
        'subject' => 'Etkinlik iptal edildi: :event',
        'intro' => '**:event** etkinliği iptal edildi. Planlanan tarih: :date.',
        'outro' => 'Senin bir şey yapmana gerek yok.',
    ],

    'application_approved' => [
        'subject' => 'Organizatör başvurun onaylandı',
        'intro' => 'Artık kendi etkinliklerini oluşturup yayınlayabilirsin.',
    ],

    'application_rejected' => [
        'subject' => 'Organizatör başvurun onaylanmadı',
        'intro' => 'Başvurunu inceledik ama bu kez onaylayamadık.',
        'reason' => '**Gerekçe:** :note',
        'outro' => 'Eksikleri tamamlayıp yeniden başvurabilirsin.',
    ],
];
