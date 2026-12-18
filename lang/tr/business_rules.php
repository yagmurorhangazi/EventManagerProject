<?php

// App\Exceptions altındaki BusinessRuleException sınıflarının kullanıcıya gösterdiği mesajlar.
return [
    'category_in_use' => 'Bu kategoride etkinlik var. Önce etkinlikleri başka bir kategoriye taşı.',
    'capacity_below_registrations' => 'Kapasite, kayıtlı kişi sayısının altına indirilemez.',
    'invalid_event_status_transition' => 'Etkinlik bu duruma geçirilemez. Yayındaki bir etkinlik taslağa dönmez, iptal edilen yeniden açılmaz.',
    'event_not_published' => 'Bu etkinlik kayda açık değil.',
    'event_already_started' => 'Etkinlik başladığı için kayıtlarda değişiklik yapılamaz.',
    'event_full' => 'Kontenjan doldu. Biri kaydını iptal ederse yeniden deneyebilirsin.',
    'already_registered' => 'Bu etkinliğe zaten kayıtlısın.',
    'not_registered' => 'Bu etkinlikte iptal edilecek bir kaydın yok.',
    'application_already_pending' => 'Değerlendirme bekleyen bir başvurun zaten var.',
    'application_already_reviewed' => 'Bu başvuru daha önce değerlendirilmiş.',
];
