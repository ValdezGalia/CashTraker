@extends('layouts.auth')

@section('title')
    Administra tus presupuestos
@endsection

@section('nav-link-auth')
    <a href={{ route('login') }} class="text-white font-bold uppercase p-2">Iniciar sesión</a>
@endsection

@section('auth-contents')
    @if(session('success'))
        <x-alert type="success" :message="session('success')" />
    @endif
@endsection