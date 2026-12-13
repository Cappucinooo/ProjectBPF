<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryAssignment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(): View
    {
        return view('tahu.admin.users.index', [
            'users' => User::query()->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('tahu.admin.users.create', [
            'user' => new User,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:user,username'],
            'email' => ['required', 'email', 'max:255', 'unique:user,email'],
            'role' => ['required', Rule::in([
                User::ROLE_ADMINISTRATOR,
                User::ROLE_CUSTOMER,
                User::ROLE_COURIER,
            ])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('tahu.admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('user', 'username')->ignore($user)],
            'email' => ['required', 'email', 'max:255', Rule::unique('user', 'email')->ignore($user)],
            'role' => ['required', Rule::in([
                User::ROLE_ADMINISTRATOR,
                User::ROLE_CUSTOMER,
                User::ROLE_COURIER,
            ])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $user, $validated): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $nextRole = $validated['role'];

            if (
                $user->isCourier()
                && $nextRole !== User::ROLE_COURIER
                && $this->hasActiveDeliveryAssignments($user)
            ) {
                throw ValidationException::withMessages([
                    'role' => 'Kurir dengan pesanan aktif tidak dapat diubah role-nya.',
                ]);
            }

            if ($user->isAdministrator() && $nextRole !== User::ROLE_ADMINISTRATOR) {
                if ((string) $request->user()->getAuthIdentifier() === (string) $user->getKey()) {
                    throw ValidationException::withMessages([
                        'role' => 'Anda tidak dapat mengubah role administrator akun sendiri.',
                    ]);
                }

                $administratorCount = User::query()
                    ->where('role', User::ROLE_ADMINISTRATOR)
                    ->lockForUpdate()
                    ->count();

                if ($administratorCount <= 1) {
                    throw ValidationException::withMessages([
                        'role' => 'Setidaknya harus ada satu administrator.',
                    ]);
                }
            }

            $user->fill(Arr::only($validated, ['name', 'username', 'email', 'role']));

            if (filled($validated['password'] ?? null)) {
                $user->password = $validated['password'];
            }

            $user->save();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data user berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if(
            (string) $request->user()->getAuthIdentifier() === (string) $user->getKey(),
            403,
            'Administrator tidak dapat menghapus akunnya sendiri.',
        );

        DB::transaction(function () use ($user): void {
            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($user->isAdministrator()) {
                $administratorCount = User::query()
                    ->where('role', User::ROLE_ADMINISTRATOR)
                    ->lockForUpdate()
                    ->count();

                if ($administratorCount <= 1) {
                    throw ValidationException::withMessages([
                        'user' => 'Administrator terakhir tidak dapat dihapus.',
                    ]);
                }
            }

            if ($user->isCourier() && $this->hasActiveDeliveryAssignments($user)) {
                throw ValidationException::withMessages([
                    'user' => 'Kurir dengan pesanan aktif tidak dapat dihapus.',
                ]);
            }

            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User berhasil dihapus.');
    }

    private function hasActiveDeliveryAssignments(User $user): bool
    {
        return $user->deliveryAssignments()
            ->whereIn('status', [
                DeliveryAssignment::STATUS_PENDING,
                DeliveryAssignment::STATUS_ACCEPTED,
            ])
            ->exists();
    }
}
