<?php

namespace App\Http\Controllers\Web;

use App\Events\ParcelStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Parcel;
use Illuminate\Http\Request;

class AdminColisController extends Controller
{
    /**
     * Liste de tous les colis avec filtres
     */
    public function index(Request $request)
    {
        $query = Parcel::with([
            'originAgency.city',
            'destinationAgency.city',
            'createdBy',
        ])->latest();

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par ville de destination
        if ($request->filled('city_id')) {
            $query->whereHas('destinationAgency', function ($q) use ($request) {
                $q->where('city_id', $request->city_id);
            });
        }

        // Recherche par numéro ou nom destinataire
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%$search%")
                  ->orWhere('recipient_name', 'like', "%$search%")
                  ->orWhere('sender_name', 'like', "%$search%");
            });
        }

        $parcels = $query->paginate(20)->withQueryString();
        $cities  = City::orderBy('name')->get();

        // Stats rapides
        $stats = [
            'total'      => Parcel::count(),
            'enregistre' => Parcel::where('status', 'enregistre')->count(),
            'en_transit' => Parcel::where('status', 'en_transit')->count(),
            'arrive'     => Parcel::where('status', 'arrive')->count(),
        ];

        return view('admin.colis.index', compact('parcels', 'cities', 'stats'));
    }

    /**
     * Détail d'un colis
     */
    public function show(Parcel $parcel)
    {
        $parcel->load([
            'originAgency.city',
            'destinationAgency.city',
            'createdBy.agency',
            'statusLogs.changedBy.agency',
        ]);

        return view('admin.colis.show', compact('parcel'));
    }

    /**
     * Expédier un colis (admin)
     */
    public function ship(Request $request, Parcel $parcel)
    {
        if ($parcel->status !== 'enregistre') {
            return back()->with('error', 'Ce colis ne peut pas être expédié.');
        }

        $oldStatus = $parcel->status;
        $parcel->update(['status' => 'en_transit']);

        event(new ParcelStatusUpdated(
            parcel:    $parcel->load(['originAgency.city', 'destinationAgency.city']),
            oldStatus: $oldStatus,
            newStatus: 'en_transit',
            changedBy: auth()->user(),
            note:      $request->note ?? 'Expédié via interface admin'
        ));

        return back()->with('success', 'Colis marqué en transit avec succès.');
    }

    /**
     * Confirmer la réception (admin)
     */
    public function receive(Request $request, Parcel $parcel)
    {
        if ($parcel->status === 'arrive') {
            return back()->with('error', 'Ce colis est déjà arrivé.');
        }

        $oldStatus = $parcel->status;
        $parcel->update(['status' => 'arrive']);

        event(new ParcelStatusUpdated(
            parcel:    $parcel->load(['originAgency.city', 'destinationAgency.city']),
            oldStatus: $oldStatus,
            newStatus: 'arrive',
            changedBy: auth()->user(),
            note:      $request->note ?? 'Réception confirmée via interface admin'
        ));

        return back()->with('success', 'Réception confirmée. Le destinataire a été notifié.');
    }
}