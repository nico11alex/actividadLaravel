@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<h1 style="margin-bottom: 30px;">Mi Perfil</h1>

<div style="max-width: 600px;">
    @if (Laravel\Fortify\Features::canUpdateProfileInformation())
        <div class="card">
            @livewire('profile.update-profile-information-form')
        </div>
    @endif

    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
        <div class="card" style="margin-top: 30px;">
            @livewire('profile.update-password-form')
        </div>
    @endif
</div>
@endsection