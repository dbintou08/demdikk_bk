<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCaissierController extends Controller
{
    public function index()
    {
        $caissiers = User::where('role', 'caissier')
                         ->with('agency.city')
                         ->latest()
                         ->paginate(15);
        return view('admin.caissiers.index', compact('caissiers'));
    }

    public function create()
    {
        $cities = City::with('agencies')->get();
        return view('admin.caissiers.create', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'matricule' => 'required|string|unique:users,matricule',
            'email'     => 'required|email|unique:users,email',
            'agency_id' => 'nullable|exists:agencies,id',
            'password'  => 'required|min:6|confirmed',
        ]);

        User::create([
            'name'      => $request->name,
            'matricule' => strtoupper($request->matricule),
            'email'     => $request->email,
            'agency_id' => $request->agency_id,
            'password'  => bcrypt($request->password),
            'role'      => 'caissier',
            'is_active' => true,
        ]);

        return redirect()->route('admin.caissiers.index')
                         ->with('success', 'Caissier créé avec succès.');
    }

    public function toggle(User $caissier)
    {
        $caissier->update(['is_active' => !$caissier->is_active]);
        $msg = $caissier->is_active ? 'Caissier activé.' : 'Caissier désactivé.';
        return back()->with('success', $msg);
    }

    public function destroy(User $caissier)
    {
        $caissier->delete();
        return redirect()->route('admin.caissiers.index')
                         ->with('success', 'Caissier supprimé.');
    }
}