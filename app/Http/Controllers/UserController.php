<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(): View
    {
        return view('tahu.login.login');
    }

    public function create(): View
    {
        return view('tahu.login.createUser');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:user,username'],
            'email' => ['required', 'email', 'max:255', 'unique:user,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in([
                User::ROLE_CUSTOMER,
                User::ROLE_PARTNER,
            ])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'partner_status' => $validated['role'] === User::ROLE_PARTNER
                ? User::PARTNER_STATUS_PENDING
                : null,
        ]);

        if ($validated['role'] === User::ROLE_PARTNER) {
            return redirect()
                ->route('login.index')
                ->with('status', 'Pendaftaran mitra terkirim. Akun Anda menunggu persetujuan admin sebelum dapat digunakan.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('products.index');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = User::query()->findOrFail(Auth::id());

        $destination = match ($user->role) {
            User::ROLE_ADMINISTRATOR => 'admin.users.index',
            User::ROLE_COURIER => 'courier.deliveries.index',
            default => 'products.index',
        };

        return redirect()->route($destination);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index');
    }
}
