@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="container" style="padding: 40px 20px;">
    <h1 class="titulo" style="text-align: center; font-size: 45px; margin-bottom: 40px; color: var(--accent-text);">Mi Perfil</h1>

    <div class="form-card" style="max-width: 600px; margin: 0 auto; background: var(--surface); padding: 35px; border-radius: 20px;">
        


        @if($errors->any())
            <div style="background: var(--action); color: white; padding: 12px; border-radius: 10px; margin-bottom: 20px;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" novalidate>
            @csrf
            @method('PATCH')

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--accent-text);">Nombre</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required 
                       style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: var(--surface-2); color: var(--text);">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: var(--accent-text);">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required 
                       style="width: 100%; padding: 12px; border-radius: 10px; border: none; background: var(--surface-2); color: var(--text);">
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" style="width: 100%; background: #dc2626; color: white; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer;">
                    Actualizar Perfil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection