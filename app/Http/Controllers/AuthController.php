<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Laravel\Socialite\Two\InvalidStateException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Identifiants invalides.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('landing')->with('success', 'Connexion reussie.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'birth_date' => ['nullable', 'date'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'password' => Hash::make($data['password']),
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('landing')->with('success', 'Compte cree et connexion active.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Deconnexion effectuee.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            $googleUser = Socialite::driver('google')->stateless()->user();
        }

        $email = $googleUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google ne retourne pas d email pour ce compte.',
            ]);
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            Auth::login($user, true);
            $request->session()->regenerate();

            return $user->is_admin
                ? redirect()->route('admin.dashboard')
                : redirect()->route('landing')->with('success', 'Connexion Google reussie.');
        }

        $fullName = trim($googleUser->getName() ?? '');
        $parts = preg_split('/\s+/', $fullName, 2);

        $request->session()->put('google_signup', [
            'google_id' => (string) ($googleUser->getId() ?? ''),
            'name' => $fullName,
            'first_name' => $parts[0] ?? 'Google',
            'last_name' => $parts[1] ?? '',
            'email' => $email,
        ]);

        return redirect()->route('google.complete.form');
    }

    public function showGoogleCompleteForm(Request $request)
    {
        $googleSignup = $request->session()->get('google_signup');

        if (! $googleSignup) {
            return redirect()->route('login')->withErrors([
                'email' => 'Session Google expiree. Recommence la connexion Google.',
            ]);
        }

        return view('auth.google-complete', [
            'googleSignup' => $googleSignup,
        ]);
    }

    public function completeGoogleRegister(Request $request)
    {
        $googleSignup = $request->session()->get('google_signup');

        if (! $googleSignup) {
            return redirect()->route('login')->withErrors([
                'email' => 'Session Google expiree. Recommence la connexion Google.',
            ]);
        }

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date', 'before:today'],
        ]);

        $user = User::firstOrCreate(
            ['email' => $googleSignup['email']],
            [
                'name' => $googleSignup['name'] !== '' ? $googleSignup['name'] : $googleSignup['first_name'],
                'first_name' => $googleSignup['first_name'],
                'last_name' => $googleSignup['last_name'],
                'password' => Hash::make(Str::random(32)),
                'is_admin' => false,
                'oauth_token' => $googleSignup['google_id'] ?: null,
                'phone' => $data['phone'],
                'birth_date' => $data['birth_date'],
            ]
        );

        if (! $user->phone || ! $user->birth_date) {
            $user->phone = $user->phone ?: $data['phone'];
            $user->birth_date = $user->birth_date ?: $data['birth_date'];
            if (! $user->oauth_token && ! empty($googleSignup['google_id'])) {
                $user->oauth_token = $googleSignup['google_id'];
            }
            $user->save();
        }

        $request->session()->forget('google_signup');

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('landing')->with('success', 'Compte Google complete et connexion reussie.');
    }

}
