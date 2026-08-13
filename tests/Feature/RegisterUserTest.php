<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

it('Shows the registration screen.', function(){
    // forma menos optima 
    // $response = $this->get(route('register'));

    // $response->assertOk();       // Esto verifica status 200
    // $response->assertStatus(200); // Exactamente lo mismo que la línea anterior

    // $response->assertSee('Crear cuenta');
    // $response->assertSee('Registrarme');
    // $response->assertSeeInOrder(['Crear cuenta', 'Registrarme']); // Ya engloba las 2 anteriores

    $this->get(route('register'))
        ->assertOk()
        ->assertSeeInOrder([
            'Crear cuenta',
            'Registrarme'
        ]);

});

it('registers a new user as inverified and dispatches the registered event', function (){
    Event::fake();

    $response = $this->post(route('register.store'), [
        'name' => 'Juan Pérez',
        'email' => 'juan@juan.com',
        'password' => 'Pepe@77.',
        'password_confirmation' => 'Pepe@77.'
    ]);

    $response->assertRedirect(route('verification.notice'));

    $user = User::whereEmail('juan@juan.com')->first();
    expect($user)->not->toBeNull();
    expect($user->name)->toBe('Juan Pérez');   
    expect($user->email)->toBe('juan@juan.com');  
    expect($user->hasVerifiedEmail())->toBeFalse(); 

    Event::assertDispatched(Registered::class);
});

it('rejects registration with a weak password', function () {
    $this->post(route('register.store'), [
        'name' => 'Juan Pérez',
        'email' => 'juan@juan.com',
        'password' => '123456',
        'password_confirmation' => '123456'
    ])->assertInvalid(['password']);
});