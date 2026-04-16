<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;   // <-- WAJIB
use App\Models\User;           // <-- WAJIB

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function index(Request $request)
    {
        $query = User::query();

        // Filter role (hanya kalau ada value)
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }

        // Pagination + mempertahankan query filter
        $users = $query->orderBy('id', 'DESC')
                       ->paginate(20)
                       ->withQueryString();

        return view('admin.users.index', compact('users'));
    }
}
