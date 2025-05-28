<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */

    public function showAvatar() {
        return view('profile.show');
    }
    public function list() {
        return view('profile.list');
    }
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:2048', // max 2MB
        ]);
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $binaryData = file_get_contents($request->file('photo')->getRealPath());
        $user->photo = $binaryData;
        $user->save();
        if ($user->save()) {
            logger("Foto berhasil disimpan");
        } else {
            logger("Gagal menyimpan");
        }
        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function showUsername(){
        return view('profile.change-username');
    }

    public function updateUsername(Request $request):RedirectResponse
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
        ]);
        /** @var App\Models\User $user */
        $user = Auth::user();
        $user->username = $request->username;
        $user->save();
        return redirect()->back()->with('status', 'Username berhasil diubah!');
    }

    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function delete(){
        $id = Auth::user()->id;
        User::destroy($id);

        return Redirect::to('/');
    }
    public function switchaccount(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return redirect('/login');
    }
}
