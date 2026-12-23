<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            if (! Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Tu cuenta está desactivada. Contacta con un administrador.',
                ])->onlyInput('email');
            }

            if (! Auth::user()->isSuperOrAuditor()) {
                if (Auth::user()->company_id === null) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'email' => 'Tu usuario no está asignado a ninguna tienda. Contacta con un administrador.',
                    ])->onlyInput('email');
                }

                if (! Auth::user()->company || ! Auth::user()->company->is_active) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'email' => 'La tienda asignada a tu cuenta está desactivada. Contacta con el Auditor.',
                    ])->onlyInput('email');
                }
            }

            $request->session()->regenerate();
            AuditLog::record('login', Auth::user(), 'Inicio de sesión');

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => 'operator',
            'company_id' => null,
            'is_active' => true,
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('login')->withErrors([
            'email' => 'Cuenta registrada, pero tu usuario aún no está asignado a ninguna tienda. Contacta con un administrador para poder acceder.',
        ])->withInput(['email' => $data['email']]);
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            AuditLog::record('logout', Auth::user(), 'Cierre de sesión');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function profile(): View
    {
        return view('settings.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Email cannot be changed from profile
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'locale' => ['required', 'in:es,en'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $payload = [
            'name' => $data['name'],
            'locale' => $data['locale'],
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $payload['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($payload);
        app()->setLocale($data['locale']);

        return back()->with('success', __('Perfil actualizado correctamente.'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }

    public function completeOnboarding(): RedirectResponse
    {
        Auth::user()->update(['onboarding_completed_at' => now()]);

        return back();
    }
}
