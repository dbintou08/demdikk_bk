@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')

{{-- Cartes statistiques --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total colis</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Tous statuts confondus</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Enregistrés</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['enregistre'] }}</p>
        <p class="text-xs text-gray-400 mt-1">En attente d'expédition</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">En transit</p>
        <p class="text-3xl font-bold text-orange-500 mt-1">{{ $stats['en_transit'] }}</p>
        <p class="text-xs text-gray-400 mt-1">En cours de livraison</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Arrivés</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['arrive'] }}</p>
        <p class="text-xs text-gray-400 mt-1">Livrés à destination</p>
    </div>

</div>

{{-- Derniers colis --}}
<div class="bg-white rounded-xl border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Derniers colis enregistrés</h3>
        <a href="{{ route('admin.colis.index') }}"
           class="text-sm text-primary-600 hover:text-primary-800 font-medium">
            Voir tout →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-xs text-gray-500 uppercase tracking-wide">
                    <th class="px-6 py-3 text-left font-medium">N° suivi</th>
                    <th class="px-6 py-3 text-left font-medium">Destinataire</th>
                    <th class="px-6 py-3 text-left font-medium">Destination</th>
                    <th class="px-6 py-3 text-left font-medium">Montant</th>
                    <th class="px-6 py-3 text-left font-medium">Statut</th>
                    <th class="px-6 py-3 text-left font-medium">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentParcels as $parcel)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.colis.show', $parcel) }}"
                           class="font-mono text-xs text-primary-700 hover:underline">
                            {{ $parcel->tracking_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-gray-800">{{ $parcel->recipient_name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $parcel->destinationAgency->city->name }}</td>
                    <td class="px-6 py-4 font-medium">{{ number_format($parcel->amount, 0, ',', ' ') }} F</td>
                    <td class="px-6 py-4">
                        @include('admin.colis._badge', ['status' => $parcel->status])
                    </td>
                    <td class="px-6 py-4 text-gray-400 text-xs">
                        {{ $parcel->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                        Aucun colis enregistré pour le moment.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection