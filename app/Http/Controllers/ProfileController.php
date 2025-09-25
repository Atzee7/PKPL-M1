<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.settings', compact('user')); 
        // Pastikan path view sesuai foldermu
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update nama
        $user->name = $request->name;

        // Update username
        if ($request->filled('username')) {
            $user->username = $request->username;
        }

        // Update foto jika ada
        if ($request->hasFile('profile_image')) {
            // Hapus foto lama
            if ($user->profile_image) {
                Storage::delete('public/profile_images/' . $user->profile_image);
            }

            $filename = time() . '.' . $request->profile_image->extension();
            $request->profile_image->storeAs('public/profile_images', $filename);
            $user->profile_image = $filename;
        }

        $user->save();

        return redirect()->route('settings.edit')->with('success', 'Profil berhasil diperbarui!');
    }
}
