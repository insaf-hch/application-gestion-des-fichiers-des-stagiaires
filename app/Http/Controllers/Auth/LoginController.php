<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;


class LoginController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Traiter la tentative de connexion.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validation des données d'entrée
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'L\'adresse e-mail doit être valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        // Vérifier si l'utilisateur a dépassé le nombre de tentatives
        $this->ensureIsNotRateLimited($request);

        // Tentative de connexion
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Réinitialiser le compteur de tentatives
            RateLimiter::clear($this->throttleKey($request));
            
            // Régénérer la session pour la sécurité
            $request->session()->regenerate();

            // Log de connexion réussie
            Log::info('Connexion réussie', [
                'user_id' => Auth::id(),
                'email' => Auth::user()->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Redirection avec message de succès
            return redirect()->route('documents.index') // ou le nom réel de ta route
                           ->with('success', 'Connexion réussie ! Bienvenue ' . Auth::user()->name);
        }

        // Échec de connexion - incrémenter le compteur
        RateLimiter::hit($this->throttleKey($request));

        // Log de tentative échouée
        Log::warning('Tentative de connexion échouée', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Retour avec erreur
        return back()->withErrors([
            'email' => 'Ces identifiants ne correspondent à aucun compte.',
        ])->withInput($request->except('password'));
    }

    /**
     * Déconnexion de l'utilisateur.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Log de déconnexion
        Log::info('Déconnexion utilisateur', [
            'user_id' => Auth::id(),
            'email' => Auth::user()->email ?? 'N/A',
            'ip' => $request->ip(),
        ]);

        // Déconnexion
        Auth::logout();

        // Invalider la session
        $request->session()->invalidate();

        // Régénérer le token CSRF
        $request->session()->regenerateToken();

        return redirect()->route('login')
                       ->with('success', 'Vous avez été déconnecté avec succès.');
    }

    /**
     * Vérifier que l'utilisateur n'est pas limité par le rate limiting.
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => [
                'Trop de tentatives de connexion. Veuillez réessayer dans ' . 
                ceil($seconds / 60) . ' minute(s).'
            ],
        ]);
    }

    /**
     * Obtenir la clé de throttling pour les tentatives de connexion.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower($request->input('email')) . '|' . $request->ip()
        );
    }
    public function showRegisterForm()
{
    return view('auth.register'); // Assure-toi que la vue existe : resources/views/auth/register.blade.php
}

}