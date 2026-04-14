<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Parcel;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Parcel::count(),
            'enregistre' => Parcel::where('status', 'enregistre')->count(),
            'en_transit' => Parcel::where('status', 'en_transit')->count(),
            'arrive'     => Parcel::where('status', 'arrive')->count(),
        ];

        $recentParcels = Parcel::with(['destinationAgency.city', 'createdBy'])
                               ->latest()
                               ->take(10)
                               ->get();

        return view('admin.dashboard', compact('stats', 'recentParcels'));
    }
}