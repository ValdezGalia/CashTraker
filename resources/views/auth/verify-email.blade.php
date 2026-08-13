@extends('layouts.auth')

@section('title')
    Confirma tu cuenta
@endsection

@section('nav-link-auth')
    <a href={{ route('login') }} class="text-white font-bold uppercase p-2">Iniciar sesión</a>
@endsection

@section('auth-contents')
    <p class="mt-5 text-lg">Tu cuenta fue creada con exito. Ahora solo debes confirmarla, revisa tu e-mail.</p>
    
    @if(session('success'))
        <x-alert :message="session('success')" />
    @endif
    
    <form method="POST" action="{{ route('verification.send') }}">
        <input type="submit" value="Reenviar correo de verificación" class="bg-amber-500 w-full text-center mt-5 px-5 py-2 uppercase font-bold cursor-pointer">
    </form>
@endsection