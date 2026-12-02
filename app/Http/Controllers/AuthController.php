<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        // 2FA required? Log out and redirect to verify
        if ($user->two_factor_enabled) {
            Auth::logout();

            $code = $user->generateTwoFactorCode();
            Mail::to($user->email)->send(new TwoFactorCodeMail($user->name, $code));

            session([
                '2fa_user_id'  => $user->id,
                '2fa_remember' => $remember,
            ]);

            return redirect()->route('2fa.verify')
                ->with('status', 'Un code à 6 chiffres vous a été envoyé par email.');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    public function showVerifyForm()
    {
        if (! session('2fa_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.verify-2fa');
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ], [
            'code.required' => 'Entrez le code reçu par email.',
            'code.digits'   => 'Le code doit contenir 6 chiffres.',
        ]);

        $userId = session('2fa_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->verifyTwoFactorCode($request->input('code'))) {
            return back()->withErrors([
                'code' => 'Code invalide ou expiré. Demandez un nouveau code.',
            ]);
        }

        $user->clearTwoFactorCode();
        $remember = session('2fa_remember', false);
        session()->forget(['2fa_user_id', '2fa_remember']);

        Auth::loginUsingId($user->id, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function resendCode(Request $request)
    {
        $userId = session('2fa_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user) {
            return redirect()->route('login');
        }

        $code = $user->generateTwoFactorCode();
        Mail::to($user->email)->send(new TwoFactorCodeMail($user->name, $code));

        return back()->with('status', 'Nouveau code envoyé. Vérifiez votre email.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}