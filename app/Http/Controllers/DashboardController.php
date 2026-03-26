<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
   public function index(Request $request)
{
    // Jika ada parameter admin_mode di URL, set session di domain ini
    if ($request->has('admin_mode')) {
        session(['is_admin_login' => true]);
    }

    // ... sisa logic index dashboard lu ...
    return view('user.dashboard');
}

    public function profile() {
        return view('user.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request) {
        $user = Auth::user();
        
        $request->validate([
            'business_name' => 'required|string|max:255',
            'representative_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['business_name', 'representative_name', 'email', 'phone_number', 'address']);

        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($user->logo) {
                Storage::disk('public')->delete($user->logo);
            }
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $path;
        }

        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request) {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }

        Auth::user()->update(['password' => Hash::make($request->new_password)]);
        return back()->with('success', 'Password berhasil diganti!');
    }
}