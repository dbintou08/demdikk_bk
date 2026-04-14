@extends('layouts.guest')

@section('title', 'Suivre mon colis — Dem Dikk')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-900">Suivre mon colis</h2>
        <p class="text-gray-500 mt-2">Entrez votre numéro de suivi pour connaître l'état de votre colis</p>
    </div>

    {{-- Formulaire de recherche --}}
    <form method="GET" action="{{ route('tracking.index') }}"
          class="flex gap-3 mb-10">
        <input type="text" name="numero"
               value="{{ request('numero') }}"
               placeholder="Ex : DD-20250328-A8F3K"
               class="flex-1 rounded-xl border-gray-300 text-sm shadow-sm
                      focus:ring-primary-500 focus:border-primary-500"
               required>
        <button type="submit"
                class="bg-primary-700 hover:bg-primary-800 text-white font-medium
                       px-6 py-2.5 rounded-xl text-sm transition-colors whitespace-nowrap">
            Rechercher
        </button>
    </form>

    {{-- Résultat --}}
    @if(isset($parcel))
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- En-tête avec statut --}}
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Numéro de suivi</p>
                    <p class="font-mono font-bold text-gray-900 text-lg">{{ $parcel->tracking_number }}</p>
                </div>
                @include('admin.colis._badge', ['status' => $parcel->status])
            </div>

            {{-- Trajet --}}
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="flex items-center gap-4">
                    <div class="flex-1 text-center">
                        <p class="text-xs text-gray-400 mb-1">Départ</p>
                        <p class="font-semibold text-gray-800">{{ $parcel->originAgency->city->name }}</p>
                        <p class="text-xs text-gray-500">{{ $parcel->originAgency->name }}</p>
                    </div>
                    <div class="text-gray-300 text-2xl">→</div>
                    <div class="flex-1 text-center">
                        <p class="text-xs text-gray-400 mb-1">Destination</p>
                        <p class="font-semibold text-gray-800">{{ $parcel->destinationAgency->city->name }}</p>
                        <p class="text-xs text-gray-500">{{ $parcel->destinationAgency->name }}</p>
                    </div>
                </div>
            </div>

            {{-- Infos colis --}}
            <div class="px-6 py-5 border-b border-gray-100 grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Type</p>
                    <p class="font-medium text-gray-800 capitalize">{{ $parcel->type }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Quantité</p>
                    <p class="font-medium text-gray-800">{{ $parcel->quantity }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Destinataire</p>
                    <p class="font-medium text-gray-800">{{ $parcel->recipient_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Enregistré le</p>
                    <p class="font-medium text-gray-800">{{ $parcel->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>

            {{-- Historique des statuts --}}
            <div class="px-6 py-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide mb-4">Historique</p>
                <div class="space-y-3">
                    @foreach($parcel->statusLogs as $log)
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full bg-primary-500 mt-1.5 flex-shrink-0"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                @include('admin.colis._badge', ['status' => $log->new_status])
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $log->created_at->format('d/m/Y à H:i') }}
                                — {{ $log->changedBy->agency->name ?? 'Système' }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    @elseif(request('numero'))
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-5 py-4 text-center">
            Aucun colis trouvé pour le numéro <strong>{{ request('numero') }}</strong>.
            Vérifiez le numéro et réessayez.
        </div>
    @endif

</div>
@endsection