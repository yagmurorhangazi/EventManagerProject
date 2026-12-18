<?php

return [
    // Laravel'in kendi mesajları
    'failed' => 'Girdiğin bilgiler kayıtlarımızla eşleşmiyor.',
    'password' => 'Girdiğin şifre yanlış.',
    'throttle' => 'Çok fazla giriş denemesi yaptın. Lütfen :seconds saniye sonra tekrar dene.',

    // Ekran metinleri
    'password_help' => 'En az 8 karakter; en az bir harf ve bir rakam içermeli.',
    'login' => [
        'title' => 'Giriş yap',
        'remember' => 'Beni hatırla',
        'submit' => 'Giriş yap',
        'forgot' => 'Şifremi unuttum',
        'no_account' => 'Hesabın yok mu?',
    ],
    'register' => [
        'title' => 'Üye ol',
        'lead' => 'Etkinliklere katılmak ya da kendi etkinliğini düzenlemek için hesap oluştur.',
        'role' => 'Nasıl kullanacaksın?',
        'role_help' => [
            'attendee' => 'Etkinlikleri keşfet ve katıl.',
            'organizer' => 'Katıl ve kendi etkinliklerini düzenle.',
        ],
        'role_note' => 'Katılımcı seçersen sonradan tek tıkla organizatör olabilirsin.',
        'submit' => 'Hesap oluştur',
        'has_account' => 'Zaten hesabın var mı?',
    ],
    'forgot' => [
        'title' => 'Şifreni mi unuttun?',
        'lead' => 'E-posta adresini yaz, sana yeni şifre belirleyebileceğin bir bağlantı gönderelim.',
        'submit' => 'Bağlantı gönder',
        'back' => 'Giriş sayfasına dön',
    ],
    'reset' => [
        'title' => 'Yeni şifre belirle',
        'submit' => 'Şifreyi kaydet',
    ],
    'verify' => [
        'title' => 'E-postanı doğrula',
        'lead' => ':email adresine bir doğrulama bağlantısı gönderdik. Devam etmek için bağlantıya tıkla.',
        'resend' => 'Bağlantıyı tekrar gönder',
        'wrong_email' => 'Adres yanlış mı?',
        'edit_profile' => 'Profilinden düzelt',
    ],
    'confirm' => [
        'title' => 'Şifreni onayla',
        'lead' => 'Güvenliğin için devam etmeden önce şifreni tekrar gir.',
        'submit' => 'Onayla',
    ],
];
