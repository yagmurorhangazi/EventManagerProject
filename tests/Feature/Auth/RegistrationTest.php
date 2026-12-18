<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;

function registrationData(array $overrides = []): array
{
    return [
        'name' => 'Ayşe Yılmaz',
        'email' => 'ayse@example.com',
        'password' => 'guclu-sifre-1',
        'password_confirmation' => 'guclu-sifre-1',
        'role' => 'attendee',
        ...$overrides,
    ];
}

it('lets people sign up as an attendee or an organizer, but not as an admin', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSeeInOrder([UserRole::Attendee->label(), UserRole::Organizer->label()])
        ->assertSee(['value="attendee"', 'value="organizer"'], escape: false)
        ->assertDontSee('value="admin"', escape: false);
});

it('gives the account the chosen role without waiting for an approval', function (UserRole $role) {
    $this->post(route('register.store'), registrationData(['role' => $role->value]))->assertSessionHasNoErrors();

    expect(User::sole()->role)->toBe($role);
})->with([UserRole::Attendee, UserRole::Organizer]);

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
    'empty name' => [['name' => ''], 'name'],
    'name too long' => [['name' => str_repeat('a', 256)], 'name'],
    'array as name' => [['name' => ['a']], 'name'],
    'email too long' => [['email' => str_repeat('a', 250).'@example.com'], 'email'],
    'malformed email' => [['email' => 'gecersiz'], 'email'],
    'email already taken' => [['email' => 'kayitli@example.com'], 'email'],
    'email taken in another case' => [['email' => 'KAYITLI@example.com'], 'email'],
    'short password' => [['password' => 'abc1', 'password_confirmation' => 'abc1'], 'password'],
    'password without a number' => [['password' => 'sadeceharf', 'password_confirmation' => 'sadeceharf'], 'password'],
    'admin as role' => [['role' => 'admin'], 'role'],
    'unknown role' => [['role' => 'superuser'], 'role'],
    'array as role' => [['role' => ['organizer']], 'role'],
    'confirmation mismatch' => [['password_confirmation' => 'baska-sifre-1'], 'password'],
]);

it('requires every field', function (string $field) {
    $this->post(route('register.store'), Arr::except(registrationData(), $field))->assertSessionHasErrors($field);

    $this->assertGuest();
})->with(['name', 'email', 'password', 'role']);

it('limits how many registrations one address can attempt', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('register.store'), [])->assertRedirect();
    }

    $this->post(route('register.store'), [])->assertTooManyRequests();

    // Sınır yalnızca form gönderimlerini kapsar, sayfayı görüntülemeyi değil.
    $this->get(route('register'))->assertOk();
});

it('counts the attempts of each address and each form separately', function () {
    foreach (range(1, 6) as $attempt) {
        $response = $this->post(route('register.store'), []);
    }
    $response->assertTooManyRequests();

    $this->post(route('password.email'), [])->assertRedirect();
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])->post(route('register.store'), [])->assertRedirect();
});
