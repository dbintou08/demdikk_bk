<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $parcel = null;

        if ($request->filled('numero')) {
            $parcel = Parcel::with([
                'originAgency.city',
                'destinationAgency.city',
                'statusLogs.changedBy.agency',
            ])->where('tracking_number', strtoupper($request->numero))
              ->first();
        }

        return view('tracking.index', compact('parcel'));
    }
}