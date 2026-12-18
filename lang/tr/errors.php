<?php

return [
    'home' => 'Ana sayfaya dön',

    '403' => [
        'title' => 'Bu sayfayı açma iznin yok',
        'message' => 'Yanlış hesapla giriş yapmış olabilirsin.',
    ],
    '404' => [
        'title' => 'Sayfa bulunamadı',
        'message' => 'Adres yanlış yazılmış ya da sayfa kaldırılmış olabilir.',
    ],
    '419' => [
        'title' => 'Sayfanın süresi doldu',
        'message' => 'Sayfa uzun süre açık kaldı. Geri dön, sayfayı yenile ve yeniden dene.',
    ],
    '429' => [
        'title' => 'Çok fazla deneme yaptın',
        'message' => 'Bir dakika bekleyip yeniden dene.',
    ],
    '500' => [
        'title' => 'Bir şeyler ters gitti',
        'message' => 'Sorun bizden kaynaklanıyor ve kaydedildi. Biraz sonra yeniden dene.',
    ],
    '503' => [
        'title' => 'Kısa bir bakımdayız',
        'message' => 'Birkaç dakika içinde geri döneceğiz.',
    ],
];
