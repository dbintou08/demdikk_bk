@extends('layouts.guest')

@section('title', 'Connexion — Dem Dikk Admin')

@section('content')
<div class="max-w-md mx-auto">

    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Administration</h2>
        <p class="text-gray-500 mt-1 text-sm">Connectez-vous à votre espace</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3 mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Matricule
                </label>
                <input type="text" name="matricule" value="{{ old('matricule') }}"
                       placeholder="Ex : ADMIN001"
                       class="w-full rounded-lg border-gray-300 shadow-sm text-sm
                              focus:ring-primary-500 focus:border-primary-500"
                       required autofocus>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Mot de passe
                </label>
                <input type="password" name="password"
                       placeholder="••••••••"
                       class="w-full rounded-lg border-gray-300 shadow-sm text-sm
                              focus:ring-primary-500 focus:border-primary-500"
                       required>
            </div>

            <button type="submit"
                    class="w-full bg-primary-700 hover:bg-primary-800 text-white font-medium
                           py-2.5 px-4 rounded-lg text-sm transition-colors">
                Se connecter
            </button>
        </form>
    </div>
</div>
@endsection