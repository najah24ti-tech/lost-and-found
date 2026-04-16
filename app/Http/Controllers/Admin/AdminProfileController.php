<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        return view('admin.profile.index', compact('admin'));
    }

    public function edit()
    {
        $admin = Auth::user();
        return view('admin.profile.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'name'  => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

    if ($request->hasFile('photo')) {

        if ($admin->avatar && Storage::exists('public/'.$admin->avatar)) {
            Storage::delete('public/'.$admin->avatar);
        }

        $admin->avatar = $request->file('photo')->store('admin/photo', 'public');
    }

        $admin->name = $request->name;
        $admin->save();

        return redirect()->route('admin.profile.index')->with('success', 'Profile berhasil diperbarui.');
    }
}
