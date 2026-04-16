<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Found;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FoundController extends Controller
{
    /** =============  LIST DATA PENEMUAN  ============= */
    public function index(Request $request)
    {
        $query = Found::with('user')
                      ->where('user_id', Auth::id());

        // SEARCH (nama barang / deskripsi)
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('item_name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        // FILTER lokasi
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // FILTER tanggal ditemukan
        if ($request->filled('date')) {
            $query->where('found_date', $request->date);
        }

        // Lokasi unik untuk dropdown
        $locations = Found::where('user_id', Auth::id())
                          ->select('location')
                          ->whereNotNull('location')
                          ->distinct()
                          ->orderBy('location')
                          ->pluck('location');

        // Pagination
        $founds = $query->orderBy('created_at', 'desc')
                        ->paginate(3)
                        ->withQueryString();

        return view('user.found.index', compact('founds', 'locations'));
    }


    /** =============  FORM LAPORAN  ============= */
    public function create()
    {
        return view('user.found.create');
    }


    /** =============  SIMPAN  ============= */
    public function store(Request $request)
    {
        $request->validate([
            'item_name'   => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'found_date'  => 'required|date',
            'description' => 'required|string',
            'phone'       => 'required|string|max:20',
            'photo'       => 'nullable|image|max:2048',
        ]);

        $photo = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('found_photos', 'public');
        }

        Found::create([
            'user_id'     => Auth::id(),
            'item_name'   => $request->item_name,
            'location'    => $request->location,
            'found_date'  => $request->found_date,
            'description' => $request->description,
            'phone'       => $request->phone,
            'photo'       => $photo,
            'status'      => 'pending',
        ]);

        return redirect()->route('found.index')
                         ->with('success', 'Laporan penemuan berhasil dikirim!');
    }


    /** =============  EDIT  ============= */
    public function edit($id)
    {
        $found = Found::where('user_id', Auth::id())->findOrFail($id);
        return view('user.found.edit', compact('found'));
    }


    /** =============  UPDATE  ============= */
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_name'   => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'found_date'  => 'required|date',
            'description' => 'required|string',
            'phone'       => 'required|string|max:20',
            'photo'       => 'nullable|image|max:2048',
        ]);

        $found = Found::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('photo')) {
            if ($found->photo && Storage::disk('public')->exists($found->photo)) {
                Storage::disk('public')->delete($found->photo);
            }
            $found->photo = $request->file('photo')->store('found_photos', 'public');
        }

        $found->update([
            'item_name'   => $request->item_name,
            'location'    => $request->location,
            'found_date'  => $request->found_date,
            'description' => $request->description,
            'phone'       => $request->phone,
        ]);

        return redirect()->route('found.index')
                         ->with('success', 'Data penemuan berhasil diperbarui!');
    }


    /** =============  HAPUS DATA  ============= */
    public function destroy($id)
    {
        $found = Found::where('user_id', Auth::id())->findOrFail($id);

        if ($found->photo && Storage::disk('public')->exists($found->photo)) {
            Storage::disk('public')->delete($found->photo);
        }

        $found->delete();

        return back()->with('success', 'Data penemuan berhasil dihapus.');
    }
}
