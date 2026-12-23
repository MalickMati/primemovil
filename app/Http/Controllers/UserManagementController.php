<?php

namespace App\Http\Controllers;

use App\Mail\UserCredentialsMail;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $currentUser = Auth::user();
        $search = trim((string) $request->query('q', ''));
        $role = $request->query('role');
        $shopId = $request->query('company_id');

        $query = User::with('company')
            ->where('role', '!=', 'auditor') // Auditor is hidden from all other users
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            }));

        if ($currentUser->isSuperOrAuditor()) {
            $query->when($role && $role !== 'auditor', fn ($q) => $q->where('role', $role))
                ->when($shopId, fn ($q) => $q->where('company_id', $shopId));
        } else {
            // Shop Admin can ONLY see operators of his own shop
            $query->where('company_id', $currentUser->company_id)
                ->where('role', 'operator');
        }

        $users = $query->orderBy('role')->orderBy('name')->paginate(15)->withQueryString();
        $shops = $currentUser->isSuperOrAuditor() ? Company::orderBy('name')->get() : collect();

        return view('users.index', compact('users', 'search', 'role', 'shopId', 'shops'));
    }

    public function create(): View
    {
        $currentUser = Auth::user();
        $shops = $currentUser->isSuperOrAuditor() ? Company::orderBy('name')->get() : collect([$currentUser->company]);

        return view('users.form', [
            'managedUser' => new User([
                'role' => 'operator',
                'company_id' => $currentUser->company_id,
                'is_active' => true,
            ]),
            'shops' => $shops,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = Auth::user();

        $allowedRoles = $currentUser->isSuperOrAuditor() ? 'super_admin,admin,operator' : 'operator';
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'role' => ['required', "in:{$allowedRoles}"],
            'company_id' => ['nullable', 'exists:companies,id'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $role = $currentUser->isSuperOrAuditor() ? $data['role'] : 'operator';
        $companyId = $currentUser->isSuperOrAuditor()
            ? ($role === 'super_admin' ? null : ($data['company_id'] ?: null))
            : $currentUser->company_id;

        if (in_array($role, ['admin', 'operator'], true) && ! $companyId) {
            return back()->withInput()->with('error', 'Debes asignar una tienda al administrador u operador.');
        }

        $avatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('avatars', 'public')
            : null;

        // Auto-generate random password and email credentials to the new user
        $plainPassword = Str::password(12);

        $newUser = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'avatar_path' => $avatarPath,
            'role' => $role,
            'company_id' => $companyId,
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($plainPassword),
        ]);

        $mailSent = false;
        try {
            Mail::to($newUser->email)->send(new UserCredentialsMail($newUser, $plainPassword));
            $mailSent = true;
        } catch (\Throwable $e) {
            report($e);
        }

        $msg = $mailSent
            ? "Usuario {$newUser->name} creado. Se han enviado sus credenciales de acceso a {$newUser->email}."
            : "Usuario {$newUser->name} creado con contraseña aleatoria (configura SMTP para enviar el email automáticamente).";

        return redirect()->route('users.index')->with('success', $msg);
    }

    public function edit(User $user): View
    {
        $this->authorizeManage($user);
        $currentUser = Auth::user();
        $shops = $currentUser->isSuperOrAuditor() ? Company::orderBy('name')->get() : collect([$currentUser->company]);

        return view('users.form', ['managedUser' => $user, 'shops' => $shops]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeManage($user);
        $currentUser = Auth::user();

        $allowedRoles = $currentUser->isSuperOrAuditor() ? 'super_admin,admin,operator' : 'operator';
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', "in:{$allowedRoles}"],
            'company_id' => ['nullable', 'exists:companies,id'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $isActive = $request->boolean('is_active');
        $role = $currentUser->isSuperOrAuditor() ? $data['role'] : 'operator';
        $companyId = $currentUser->isSuperOrAuditor()
            ? ($role === 'super_admin' ? null : ($data['company_id'] ?: null))
            : $currentUser->company_id;

        if ($user->id === $currentUser->id && (! $isActive || $role !== $currentUser->role)) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta ni cambiar tu propio rol.');
        }

        if (in_array($role, ['admin', 'operator'], true) && ! $companyId) {
            return back()->withInput()->with('error', 'Debes asignar una tienda al administrador u operador.');
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $role,
            'company_id' => $companyId,
            'is_active' => $isActive,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $payload['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('users.index')->with('success', "Usuario {$user->name} actualizado correctamente.");
    }

    private function authorizeManage(User $target): void
    {
        if ($target->isAuditor()) {
            abort(404);
        }

        $currentUser = Auth::user();
        if ($currentUser->isSuperOrAuditor()) {
            return;
        }

        if ($target->role !== 'operator' || (int) $target->company_id !== (int) $currentUser->company_id) {
            abort(403, 'Solo puedes gestionar operadores de tu propia tienda.');
        }
    }
}
