<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function editAdmin()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') abort(403);
        return view('admin.profile.edit', compact('user'));
    }

    public function updateAdmin(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        return $this->update($request);
    }

    public function edit()
    {
        $user = Auth::user();
        return view('pelanggan.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diupdate');
    }
}
