@extends('layouts.app')

@section('title', 'Nouveau caissier')
@section('page-title', 'Créer un caissier')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 p-8">

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3 mb-6">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.caissiers.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Matricule</label>
                    <input type="text" name="matricule" value="{{ old('matricule') }}"
                           placeholder="Ex : CAI001"
                           class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
                           required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Agence</label>
                <select name="agency_id"
                        class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500">
                    <option value="">— Sélectionner une agence —</option>
                    @foreach($cities as $city)
                        <optgroup label="{{ $city->name }}">
                            @foreach($city->agencies as $agency)
                                <option value="{{ $agency->id }}"
                                    {{ old('agency_id') == $agency->id ? 'selected' : '' }}>
                                    {{ $agency->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mot de passe</label>
                    <input type="password" name="password"
                           class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation"
                           class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
                           required>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit"
                        class="bg-primary-700 hover:bg-primary-800 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition-colors">
                    Créer le caissier
                </button>
                <a href="{{ route('admin.caissiers.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

@endsection