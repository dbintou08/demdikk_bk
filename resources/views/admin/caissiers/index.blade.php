@extends('layouts.app')

@section('title', 'Caissiers')
@section('page-title', 'Gestion des caissiers')

@section('content')

<div class="flex justify-end mb-6">
    <a href="{{ route('admin.caissiers.create') }}"
       class="bg-primary-700 hover:bg-primary-800 text-white text-sm font-medium
              px-4 py-2.5 rounded-lg transition-colors">
        + Nouveau caissier
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-xs text-gray-500 uppercase tracking-wide">
                    <th class="px-6 py-3 text-left font-medium">Nom</th>
                    <th class="px-6 py-3 text-left font-medium">Matricule</th>
                    <th class="px-6 py-3 text-left font-medium">Agence</th>
                    <th class="px-6 py-3 text-left font-medium">Statut</th>
                    <th class="px-6 py-3 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($caissiers as $caissier)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $caissier->name }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $caissier->matricule }}</td>
                    <td class="px-6 py-4 text-gray-500">
                        {{ $caissier->agency ? $caissier->agency->name . ' — ' . $caissier->agency->city->name : '—' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($caissier->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Actif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            {{-- Toggle actif/inactif --}}
                            <form method="POST"
                                  action="{{ route('admin.caissiers.toggle', $caissier) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="text-xs text-gray-500 hover:text-gray-800 underline">
                                    {{ $caissier->is_active ? 'Désactiver' : 'Activer' }}
                                </button>
                            </form>

                            {{-- Supprimer --}}
                            <form method="POST"
                                  action="{{ route('admin.caissiers.destroy', $caissier) }}"
                                  onsubmit="return confirm('Supprimer ce caissier ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-xs text-red-500 hover:text-red-700 underline">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                        Aucun caissier enregistré.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $caissiers->links() }}
    </div>
</div>

@endsection