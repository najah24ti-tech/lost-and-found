<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function settings()
    {
        return view('user.settings');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'   => 'required|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'
        ]);

        $user = Auth::user();
        $user->name = $request->name;

        if ($request->hasFile('avatar')) {

            // Lokasi tujuan: public/storage/avatar
            $destination = public_path('storage/avatar');

            // Buat folder jika belum ada
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // Hapus avatar lama jika ada
            if (!empty($user->avatar)) {
                $oldFile = $destination . '/' . $user->avatar;
                if (file_exists($oldFile)) unlink($oldFile);
            }

            // Simpan avatar baru
            $filename = uniqid('ava_') . '.' . $request->avatar->extension();
            $request->avatar->move($destination, $filename);

            // Simpan ke database
            $user->avatar = $filename;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'          => 'required',
            'new_password'              => 'required|min:6',
            'new_password_confirmation' => 'required|same:new_password'
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with('error', 'Wrong current password');
        }

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }
}
