@extends('layouts.app')

@section('title', 'Colis — ' . $parcel->tracking_number)
@section('page-title', 'Détail du colis')

@section('content')

<div class="mb-5">
    <a href="{{ route('admin.colis.index') }}"
       class="text-sm text-gray-500 hover:text-gray-800 flex items-center gap-1">
        ← Retour à la liste
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Colonne principale --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- En-tête colis --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <p class="text-xs text-gray-400 mb-1">Numéro de suivi</p>
                    <p class="font-mono text-xl font-bold text-gray-900">
                        {{ $parcel->tracking_number }}
                    </p>
                </div>
                @include('admin.colis._badge', ['status' => $parcel->status])
            </div>

            {{-- Trajet --}}
            <div class="flex items-center gap-4 bg-gray-50 rounded-lg p-4">
                <div class="flex-1">
                    <p class="text-xs text-gray-400 mb-1">Agence départ</p>
                    <p class="font-semibold text-gray-800">{{ $parcel->originAgency->city->name }}</p>
                    <p class="text-xs text-gray-500">{{ $parcel->originAgency->name }}</p>
                </div>
                <div class="text-2xl text-gray-300 font-light">→</div>
                <div class="flex-1 text-right">
                    <p class="text-xs text-gray-400 mb-1">Agence destination</p>
                    <p class="font-semibold text-gray-800">{{ $parcel->destinationAgency->city->name }}</p>
                    <p class="text-xs text-gray-500">{{ $parcel->destinationAgency->name }}</p>
                </div>
            </div>
        </div>

        {{-- Infos colis --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-100">
                Informations du colis
            </h3>
            <div class="grid grid-cols-2 gap-5 text-sm">
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Type</p>
                    <p class="font-medium text-gray-800 capitalize">{{ $parcel->type }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Quantité</p>
                    <p class="font-medium text-gray-800">{{ $parcel->quantity }}</p>
                </div>
                @if($parcel->weight)
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Poids</p>
                    <p class="font-medium text-gray-800">{{ $parcel->weight }} kg</p>
                </div>
                @endif
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Montant payé</p>
                    <p class="font-bold text-gray-900 text-base">
                        {{ number_format($parcel->amount, 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Enregistré le</p>
                    <p class="font-medium text-gray-800">
                        {{ $parcel->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 mb-0.5">Caissier</p>
                    <p class="font-medium text-gray-800">{{ $parcel->createdBy->name }}</p>
                    <p class="text-xs text-gray-500">{{ $parcel->createdBy->agency?->name }}</p>
                </div>
            </div>
        </div>

        {{-- Expéditeur & Destinataire --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-100">
                    Expéditeur
                </h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Nom</p>
                        <p class="font-medium text-gray-800">{{ $parcel->sender_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Téléphone</p>
                        <p class="font-medium text-gray-800">{{ $parcel->sender_phone }}</p>
                    </div>
                    @if($parcel->sender_id_type)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Pièce d'identité</p>
                        <p class="font-medium text-gray-800">
                            {{ $parcel->sender_id_type }} — {{ $parcel->sender_id_number }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-100">
                    Destinataire
                </h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Nom</p>
                        <p class="font-medium text-gray-800">{{ $parcel->recipient_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Téléphone</p>
                        <p class="font-medium text-gray-800">{{ $parcel->recipient_phone }}</p>
                    </div>
                    @if($parcel->recipient_address)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Adresse</p>
                        <p class="font-medium text-gray-800">{{ $parcel->recipient_address }}</p>
                    </div>
                    @endif
                    @if($parcel->recipient_email)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Email</p>
                        <p class="font-medium text-primary-700">{{ $parcel->recipient_email }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Colonne latérale : actions + historique --}}
    <div class="space-y-6">

        {{-- Actions --}}
        @if($parcel->status !== 'arrive')
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Actions</h3>

            @if($parcel->status === 'enregistre')
            <form method="POST"
                  action="{{ route('admin.colis.ship', $parcel) }}"
                  onsubmit="return confirm('Confirmer l\'expédition de ce colis ?')">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Note (optionnelle)
                    </label>
                    <input type="text" name="note"
                           placeholder="Ex : Bus 12, départ 14h"
                           class="w-full rounded-lg border-gray-300 text-sm
                                  focus:ring-primary-500 focus:border-primary-500">
                </div>
                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white font-medium
                               py-2.5 rounded-lg text-sm transition-colors">
                    Marquer comme expédié
                </button>
            </form>
            @endif

            @if($parcel->status === 'en_transit')
            <form method="POST"
                  action="{{ route('admin.colis.receive', $parcel) }}"
                  onsubmit="return confirm('Confirmer la réception de ce colis ?')">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Note (optionnelle)
                    </label>
                    <input type="text" name="note"
                           placeholder="Ex : Reçu en bon état"
                           class="w-full rounded-lg border-gray-300 text-sm
                                  focus:ring-primary-500 focus:border-primary-500">
                </div>
                <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-medium
                               py-2.5 rounded-lg text-sm transition-colors">
                    Confirmer la réception
                </button>
            </form>
            @endif
        </div>
        @else
        <div class="bg-green-50 border border-green-200 rounded-xl p-5">
            <p class="text-green-800 text-sm font-medium">
                Ce colis est arrivé à destination.
            </p>
            <p class="text-green-600 text-xs mt-1">Aucune action requise.</p>
        </div>
        @endif

        {{-- Historique des statuts --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Historique</h3>

            @if($parcel->statusLogs->isEmpty())
                <p class="text-gray-400 text-sm">Aucun historique disponible.</p>
            @else
            <div class="space-y-4">
                @foreach($parcel->statusLogs as $log)
                <div class="flex gap-3">
                    <div class="flex flex-col items-center">
                        <div class="w-2.5 h-2.5 rounded-full mt-1 flex-shrink-0
                            @if($log->new_status === 'arrive')     bg-green-500
                            @elseif($log->new_status === 'en_transit') bg-orange-500
                            @else bg-blue-500 @endif">
                        </div>
                        @if(!$loop->last)
                        <div class="w-px flex-1 bg-gray-200 mt-1"></div>
                        @endif
                    </div>
                    <div class="pb-4">
                        @include('admin.colis._badge', ['status' => $log->new_status])
                        <p class="text-xs text-gray-400 mt-1">
                            {{ $log->created_at->format('d/m/Y à H:i') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Par {{ $log->changedBy->name }}
                            @if($log->changedBy->agency)
                                — {{ $log->changedBy->agency->name }}
                            @endif
                        </p>
                        @if($log->note)
                        <p class="text-xs text-gray-400 italic mt-0.5">
                            « {{ $log->note }} »
                        </p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>
</div>

@endsection