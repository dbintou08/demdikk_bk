@extends('layouts.app')

@section('title', 'Colis')
@section('page-title', 'Gestion des colis')

@section('content')

{{-- Stats rapides --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label' => 'Total',       'value' => $stats['total'],      'color' => 'text-gray-800'],
        ['label' => 'Enregistrés', 'value' => $stats['enregistre'], 'color' => 'text-blue-600'],
        ['label' => 'En transit',  'value' => $stats['en_transit'], 'color' => 'text-orange-500'],
        ['label' => 'Arrivés',     'value' => $stats['arrive'],     'color' => 'text-green-600'],
    ] as $card)
    <div class="bg-white rounded-xl border border-gray-200 px-5 py-4">
        <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">{{ $card['label'] }}</p>
        <p class="text-2xl font-bold mt-1 {{ $card['color'] }}">{{ $card['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Filtres --}}
<form method="GET" action="{{ route('admin.colis.index') }}"
      class="bg-white rounded-xl border border-gray-200 p-4 mb-6 flex flex-wrap gap-3 items-end">

    <div class="flex-1 min-w-[180px]">
        <label class="block text-xs font-medium text-gray-600 mb-1">Recherche</label>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="N° suivi, destinataire, expéditeur..."
               class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500">
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Statut</label>
        <select name="status"
                class="rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500">
            <option value="">Tous les statuts</option>
            <option value="enregistre"  {{ request('status') === 'enregistre'  ? 'selected' : '' }}>Enregistré</option>
            <option value="en_transit"  {{ request('status') === 'en_transit'  ? 'selected' : '' }}>En transit</option>
            <option value="arrive"      {{ request('status') === 'arrive'      ? 'selected' : '' }}>Arrivé</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Ville destination</label>
        <select name="city_id"
                class="rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500">
            <option value="">Toutes les villes</option>
            @foreach($cities as $city)
                <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex gap-2">
        <button type="submit"
                class="bg-primary-700 hover:bg-primary-800 text-white text-sm font-medium
                       px-4 py-2 rounded-lg transition-colors">
            Filtrer
        </button>
        @if(request()->hasAny(['search', 'status', 'city_id']))
            <a href="{{ route('admin.colis.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium
                      px-4 py-2 rounded-lg transition-colors">
                Réinitialiser
            </a>
        @endif
    </div>
</form>

{{-- Tableau --}}
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wide">
                    <th class="px-5 py-3 text-left font-medium">N° suivi</th>
                    <th class="px-5 py-3 text-left font-medium">Expéditeur</th>
                    <th class="px-5 py-3 text-left font-medium">Destinataire</th>
                    <th class="px-5 py-3 text-left font-medium">Trajet</th>
                    <th class="px-5 py-3 text-left font-medium">Type</th>
                    <th class="px-5 py-3 text-left font-medium">Montant</th>
                    <th class="px-5 py-3 text-left font-medium">Statut</th>
                    <th class="px-5 py-3 text-left font-medium">Date</th>
                    <th class="px-5 py-3 text-left font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($parcels as $parcel)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.colis.show', $parcel) }}"
                           class="font-mono text-xs font-bold text-primary-700 hover:underline">
                            {{ $parcel->tracking_number }}
                        </a>
                    </td>
                    <td class="px-5 py-3 text-gray-700">{{ $parcel->sender_name }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $parcel->recipient_name }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">
                        <span class="font-medium text-gray-700">{{ $parcel->originAgency->city->name }}</span>
                        <span class="mx-1">→</span>
                        <span class="font-medium text-gray-700">{{ $parcel->destinationAgency->city->name }}</span>
                    </td>
                    <td class="px-5 py-3 capitalize text-gray-600">{{ $parcel->type }}</td>
                    <td class="px-5 py-3 font-medium text-gray-800">
                        {{ number_format($parcel->amount, 0, ',', ' ') }} F
                    </td>
                    <td class="px-5 py-3">
                        @include('admin.colis._badge', ['status' => $parcel->status])
                    </td>
                    <td class="px-5 py-3 text-gray-400 text-xs">
                        {{ $parcel->created_at->format('d/m/Y') }}<br>
                        {{ $parcel->created_at->format('H:i') }}
                    </td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.colis.show', $parcel) }}"
                           class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                            Voir →
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-5 py-12 text-center text-gray-400">
                        Aucun colis trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($parcels->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $parcels->links() }}
    </div>
    @endif
</div>

@endsection