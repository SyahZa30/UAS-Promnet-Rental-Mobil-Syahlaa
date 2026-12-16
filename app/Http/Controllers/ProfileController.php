<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    
    public function edit(Request $request): View //Menampilkan halaman form edit profil
    {
        return view('profile.edit', [
            'user' => $request->user(), //mengirim data user yang sedang login
        ]);
    }

    
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated()); //Mengisi perubahan nama/email yang sudah lolos validasi

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null; 
        }

        $request->user()->save(); ////simpan lewar save

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

   
    public function destroy(Request $request): RedirectResponse 
    {
        $request->validateWithBag('userDeletion', [ 
            'password' => ['required', 'current_password'], //Memverifikasi kata sandi
        ]);

        $user = $request->user();

        Auth::logout(); //mengeluarkan sesi login

        $user->delete(); //menghapus akun dari database

        $request->session()->invalidate(); //membersihkan token sesi
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
