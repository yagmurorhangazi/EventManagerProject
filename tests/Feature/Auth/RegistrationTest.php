<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

function registrationData(array $overrides = []): array
{
    return [
        'name' => 'Ayşe Yılmaz',
        'email' => 'ayse@example.com',
        'password' => 'guclu-sifre-1',
        'password_confirmation' => 'guclu-sifre-1',
        ...$overrides,
    ];
}

it('shows the registration form', function () {
    $this->get(route('register'))->assertOk()->assertSee(__('auth.register.title'));
});

it('registers a user and sends a verification email', function () {
    Notification::fake();

    $this->post(route('register.store'), registrationData(['email' => 'Ayse@Example.com']))
        ->assertRedirect(route('dashboard'));

    $user = User::sole();

    expect($user->email)->toBe('ayse@example.com')
        ->and($user->hasVerifiedEmail())->toBeFalse()
        ->and($user->password)->not->toBe('guclu-sifre-1');

    $this->assertAuthenticatedAs($user);
    Notification::assertSentTo($user, VerifyEmail::class);
});

it('rejects invalid registration data', function (array $overrides, string $field) {
    User::factory()->create(['email' => 'kayitli@example.com']);

    $this->post(route('register.store'), registrationData($overrides))->assertSessionHasErrors($field);

    $this->assertGuest();
    expect(User::count())->toBe(1);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'malformed email' => [['email' => 'gecersiz'], 'email'],
    'email already taken' => [['email' => 'kayitli@example.com'], 'email'],
    'email taken in another case' => [['email' => 'KAYITLI@example.com'], 'email'],
    'short password' => [['password' => 'abc1', 'password_confirmation' => 'abc1'], 'password'],
    'password without a number' => [['password' => 'sadeceharf', 'password_confirmation' => 'sadeceharf'], 'password'],
    'confirmation mismatch' => [['password_confirmation' => 'baska-sifre-1'], 'password'],
]);

it('limits how many registrations one address can attempt', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('register.store'), [])->assertRedirect();
    }

    $this->post(route('register.store'), [])->assertTooManyRequests();

    // Sınır yalnızca form gönderimlerini kapsar, sayfayı görüntülemeyi değil.
    $this->get(route('register'))->assertOk();
});
