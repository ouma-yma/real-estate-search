<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile.edit', ['user' => Auth::user()]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ], [
            'current_password.required'       => 'Votre mot de passe actuel est requis.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required'               => 'Le nouveau mot de passe est requis.',
            'password.confirmed'              => 'La confirmation ne correspond pas.',
            'password.min'                    => 'Le mot de passe doit contenir au moins 10 caractères.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status_password', 'Mot de passe mis à jour avec succès.');
    }

    public function toggleTwoFactor(Request $request)
    {
        $user   = $request->user();
        $enable = ! $user->two_factor_enabled;

        $user->update([
            'two_factor_enabled'    => $enable,
            'two_factor_code'       => null,
            'two_factor_expires_at' => null,
        ]);

        return back()->with(
            'status_2fa',
            $enable
                ? 'Double authentification activée. Vous recevrez un code par email à chaque connexion.'
                : 'Double authentification désactivée.'
        );
    }
}