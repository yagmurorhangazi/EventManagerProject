<?php

use Laravel\Fortify\Features;

return [

    'guard' => 'web',

    'passwords' => 'users',

    'username' => 'email',

    'email' => 'email',

    // Ali@x.com ile ali@x.com aynı hesap sayılır.
    'lowercase_usernames' => true,

    'home' => '/dashboard',

    'prefix' => '',

    'domain' => null,

    // "auth-forms" sınırlayıcısı FortifyServiceProvider içinde tanımlıdır.
    'middleware' => ['web', 'throttle:auth-forms'],

    'limiters' => [
        // Boş bırakıldığında Fortify, e-posta + IP başına dakikada 5 hatalı denemeden
        // sonra 429 sayfası yerine giriş formunda anlaşılır bir uyarı gösterir.
        'login' => null,
    ],

    'views' => true,

    'features' => [
        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
        Features::updateProfileInformation(),
        Features::updatePasswords(),
    ],

];
