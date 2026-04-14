<?php

namespace App\Http\Controllers\Api;

use App\Events\ParcelStatusUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParcelRequest;
use App\Http\Requests\UpdateParcelStatusRequest;
use App\Models\Parcel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParcelController extends Controller
{
    /**
     * Créer un nouveau colis
     * POST /api/parcels
     */
    public function store(StoreParcelRequest $request): JsonResponse
    {
        $user = $request->user();

        // Calculer le montant automatiquement
        $amount = Parcel::calculateAmount(
            $request->type,
            $request->quantity
        );

        // Créer le colis
        $parcel = Parcel::create([
            'created_by'             => $user->id,
            'origin_agency_id'       => $user->agency_id,
            'destination_agency_id'  => $request->destination_agency_id,
            'tracking_number'        => Parcel::generateTrackingNumber(),
            'type'                   => $request->type,
            'quantity'               => $request->quantity,
            'weight'                 => $request->weight,
            'amount'                 => $amount,
            'sender_name'            => $request->sender_name,
            'sender_phone'           => $request->sender_phone,
            'sender_id_type'         => $request->sender_id_type,
            'sender_id_number'       => $request->sender_id_number,
            'recipient_name'         => $request->recipient_name,
            'recipient_phone'        => $request->recipient_phone,
            'recipient_address'      => $request->recipient_address,
            'recipient_email'        => $request->recipient_email,
            'status'                 => 'enregistre',
        ]);

        // Déclencher l'événement (log + email)
        event(new ParcelStatusUpdated(
            parcel:    $parcel->load(['originAgency.city', 'destinationAgency.city']),
            oldStatus: null,
            newStatus: 'enregistre',
            changedBy: $user,
            note:      'Colis enregistré'
        ));

        return response()->json([
            'success'         => true,
            'message'         => 'Colis enregistré avec succès.',
            'tracking_number' => $parcel->tracking_number,
            'amount'          => $parcel->amount,
            'parcel'          => $this->formatParcel($parcel),
        ], 201);
    }

    /**
     * Lister les colis du caissier connecté
     * GET /api/parcels
     */
    public function index(Request $request): JsonResponse
    {
        $query = Parcel::where('created_by', $request->user()->id)
                       ->with(['destinationAgency.city'])
                       ->latest();

        // Filtres optionnels
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('tracking_number', 'like', '%' . $request->search . '%');
        }

        $parcels = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data'    => $parcels,
        ]);
    }

    /**
     * Détail d'un colis
     * GET /api/parcels/{tracking_number}
     */
    public function show(string $trackingNumber): JsonResponse
    {
        $parcel = Parcel::with([
            'originAgency.city',
            'destinationAgency.city',
            'createdBy',
            'statusLogs.changedBy',
        ])->where('tracking_number', strtoupper($trackingNumber))->first();

        if (!$parcel) {
            return response()->json([
                'success' => false,
                'message' => 'Colis introuvable.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'parcel'  => $this->formatParcel($parcel),
        ]);
    }

    /**
     * Marquer un colis comme "En transit"
     * POST /api/parcels/ship
     */
    public function ship(UpdateParcelStatusRequest $request): JsonResponse
    {
        $parcel = Parcel::where('tracking_number', strtoupper($request->tracking_number))
                        ->where('origin_agency_id', $request->user()->agency_id)
                        ->first();

        if (!$parcel) {
            return response()->json([
                'success' => false,
                'message' => 'Colis introuvable dans votre agence.',
            ], 404);
        }

        if ($parcel->status !== 'enregistre') {
            return response()->json([
                'success' => false,
                'message' => 'Ce colis ne peut pas être expédié (statut actuel : ' . $parcel->status . ').',
            ], 422);
        }

        $oldStatus = $parcel->status;
        $parcel->update(['status' => 'en_transit']);

        event(new ParcelStatusUpdated(
            parcel:    $parcel->load(['originAgency.city', 'destinationAgency.city']),
            oldStatus: $oldStatus,
            newStatus: 'en_transit',
            changedBy: $request->user(),
            note:      $request->note
        ));

        return response()->json([
            'success' => true,
            'message' => 'Colis marqué en transit.',
            'parcel'  => $this->formatParcel($parcel),
        ]);
    }

    /**
     * Confirmer la réception d'un colis
     * POST /api/parcels/receive
     */
    public function receive(UpdateParcelStatusRequest $request): JsonResponse
    {
        $parcel = Parcel::where('tracking_number', strtoupper($request->tracking_number))
                        ->where('destination_agency_id', $request->user()->agency_id)
                        ->first();

        if (!$parcel) {
            return response()->json([
                'success' => false,
                'message' => 'Colis introuvable dans votre agence de destination.',
            ], 404);
        }

        if ($parcel->status === 'arrive') {
            return response()->json([
                'success' => false,
                'message' => 'Ce colis est déjà marqué comme arrivé.',
            ], 422);
        }

        $oldStatus = $parcel->status;
        $parcel->update(['status' => 'arrive']);

        event(new ParcelStatusUpdated(
            parcel:    $parcel->load(['originAgency.city', 'destinationAgency.city']),
            oldStatus: $oldStatus,
            newStatus: 'arrive',
            changedBy: $request->user(),
            note:      $request->note
        ));

        return response()->json([
            'success' => true,
            'message' => 'Réception confirmée. Le destinataire a été notifié.',
            'parcel'  => $this->formatParcel($parcel),
        ]);
    }

    /**
     * Suivi public par numéro (sans authentification)
     * GET /api/track/{tracking_number}
     */
    public function track(string $trackingNumber): JsonResponse
    {
        $parcel = Parcel::with([
            'originAgency.city',
            'destinationAgency.city',
            'statusLogs' => fn($q) => $q->orderBy('created_at'),
        ])->where('tracking_number', strtoupper($trackingNumber))->first();

        if (!$parcel) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun colis trouvé pour ce numéro de suivi.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'parcel'  => [
                'tracking_number'     => $parcel->tracking_number,
                'status'              => $parcel->status,
                'type'                => $parcel->type,
                'recipient_name'      => $parcel->recipient_name,
                'origin_city'         => $parcel->originAgency->city->name,
                'origin_agency'       => $parcel->originAgency->name,
                'destination_city'    => $parcel->destinationAgency->city->name,
                'destination_agency'  => $parcel->destinationAgency->name,
                'registered_at'       => $parcel->created_at->format('d/m/Y H:i'),
                'history'             => $parcel->statusLogs->map(fn($log) => [
                    'status'    => $log->new_status,
                    'date'      => $log->created_at->format('d/m/Y H:i'),
                ]),
            ],
        ]);
    }

    /**
     * Statistiques du jour pour le caissier
     * GET /api/parcels/stats
     */
    public function stats(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $today  = now()->toDateString();

        return response()->json([
            'success' => true,
            'stats'   => [
                'enregistre' => Parcel::where('created_by', $userId)
                                      ->whereDate('created_at', $today)
                                      ->where('status', 'enregistre')->count(),
                'en_transit' => Parcel::where('created_by', $userId)
                                      ->whereDate('created_at', $today)
                                      ->where('status', 'en_transit')->count(),
                'arrive'     => Parcel::where('created_by', $userId)
                                      ->whereDate('created_at', $today)
                                      ->where('status', 'arrive')->count(),
                'total_today' => Parcel::where('created_by', $userId)
                                       ->whereDate('created_at', $today)->count(),
            ],
        ]);
    }

    // Formater un colis pour la réponse JSON
    private function formatParcel(Parcel $parcel): array
    {
        return [
            'id'                     => $parcel->id,
            'tracking_number'        => $parcel->tracking_number,
            'status'                 => $parcel->status,
            'type'                   => $parcel->type,
            'quantity'               => $parcel->quantity,
            'weight'                 => $parcel->weight,
            'amount'                 => $parcel->amount,
            'sender_name'            => $parcel->sender_name,
            'sender_phone'           => $parcel->sender_phone,
            'recipient_name'         => $parcel->recipient_name,
            'recipient_phone'        => $parcel->recipient_phone,
            'recipient_address'      => $parcel->recipient_address,
            'origin_agency'          => $parcel->originAgency?->name,
            'origin_city'            => $parcel->originAgency?->city?->name,
            'destination_agency'     => $parcel->destinationAgency?->name,
            'destination_city'       => $parcel->destinationAgency?->city?->name,
            'created_at'             => $parcel->created_at?->format('d/m/Y H:i'),
        ];
    }
}