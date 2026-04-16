<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lost;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LostController extends Controller
{
    /** =============  VIEW LIST DATA USER  ============= */
    public function index(Request $request)
    {
        // Base query: hanya data milik user yang login
        $query = Lost::with('user')
                     ->where('user_id', Auth::id());

        // SEARCH: parameter q (nama barang / deskripsi)
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('item_name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        // FILTER by lokasi (exact match)
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Ambil daftar lokasi unik milik user untuk dropdown filter
        $locations = Lost::where('user_id', Auth::id())
                         ->select('location')
                         ->whereNotNull('location')
                         ->distinct()
                         ->orderBy('location')
                         ->pluck('location');

        // Pagination + order
        $losts = $query->orderBy('created_at', 'desc')
                       ->paginate(5)
                       ->withQueryString();

        return view('user.lost.index', compact('losts', 'locations'));
    }


    /** =============  FORM INPUT KEHILANGAN  ============= */
    public function create()
    {
        return view('user.lost.create');
    }


    /** =============  SAVE DATA KE DATABASE  ============= */
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'location'  => 'required|string|max:255',
            'lost_date' => 'required|date',
            'description' => 'required|string',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('lost_photos', 'public'); 
        }

        Lost::create([
            'user_id' => Auth::id(),
            'item_name' => $request->item_name,
            'location' => $request->location,
            'lost_date' => $request->lost_date,
            'description' => $request->description,
            'phone' => $request->phone,
            'photo' => $photo,
            'status' => 'pending',
        ]);

        return redirect()->route('lost.index')
                         ->with('success', 'Pengajuan kehilangan berhasil dikirim!');
    }


    /** =============  EDIT DATA  ============= */
    public function edit($id)
    {
        $lost = Lost::where('user_id', Auth::id())->findOrFail($id);
        return view('user.lost.edit', compact('lost'));
    }


    /** =============  UPDATE DATA  ============= */
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'location'  => 'required|string|max:255',
            'lost_date' => 'required|date',
            'description' => 'required|string',
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|max:2048',
        ]);

        $lost = Lost::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('photo')) {
            if ($lost->photo && Storage::disk('public')->exists($lost->photo)) {
                Storage::disk('public')->delete($lost->photo);
            }
            $lost->photo = $request->file('photo')->store('lost_photos', 'public');
        }

        $lost->update([
            'item_name' => $request->item_name,
            'location'  => $request->location,
            'lost_date' => $request->lost_date,
            'description' => $request->description,
            'phone' => $request->phone,
        ]);

        return redirect()->route('lost.index')
                         ->with('success', 'Data berhasil diperbarui!');
    }


    /** =============  HAPUS DATA  ============= */
    public function destroy($id)
    {
        $lost = Lost::where('user_id', Auth::id())->findOrFail($id);

        if ($lost->photo && Storage::disk('public')->exists($lost->photo)) {
            Storage::disk('public')->delete($lost->photo); 
        }

        $lost->delete();

        return back()->with('success', 'Data telah dihapus.');
    }
}
