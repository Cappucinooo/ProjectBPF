<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return view('tahu.customer.profile.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('user', 'username')->ignore($user)],
            'email' => ['required', 'email', 'max:255', Rule::unique('user', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:1024'],
            'current_password' => [
                Rule::requiredIf($request->input('email') !== $user->email),
                'current_password',
            ],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'gender.in' => 'Gender yang dipilih tidak valid.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'profile_photo.image' => 'Foto profil harus berupa gambar JPG atau PNG.',
            'profile_photo.mimes' => 'Foto profil hanya boleh berupa JPG atau PNG.',
            'profile_photo.extensions' => 'Foto profil hanya boleh berupa JPG atau PNG.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 1 MB.',
            'current_password.required' => 'Masukkan password saat ini untuk mengubah email.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $previousPhotoPath = $user->profile_photo_path;
        $profilePhoto = $request->file('profile_photo');

        DB::transaction(function () use ($user, $validated, $profilePhoto): void {
            $currentUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $usernameChanged = $validated['username'] !== $currentUser->username;

            if ($usernameChanged && $currentUser->username_changed_at !== null) {
                throw ValidationException::withMessages([
                    'username' => 'Username hanya dapat diubah satu kali.',
                ]);
            }

            $emailChanged = $validated['email'] !== $currentUser->email;
            $currentUser->fill([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
            ]);

            if ($usernameChanged) {
                $currentUser->username_changed_at = now();
            }

            if ($emailChanged) {
                $currentUser->email_verified_at = null;
            }

            if ($profilePhoto instanceof UploadedFile) {
                $currentUser->profile_photo_path = $this->storePhoto($profilePhoto);
            }

            $currentUser->save();
        });

        if ($profilePhoto instanceof UploadedFile && $previousPhotoPath !== null) {
            $this->deletePhoto($previousPhotoPath);
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profil berhasil diperbarui.');
    }

    private function storePhoto(UploadedFile $photo): string
    {
        $photoPath = $photo->storePublicly('profile-photos', 'public');

        if ($photoPath === false) {
            throw new RuntimeException('Foto profil gagal disimpan.');
        }

        return $photoPath;
    }

    private function deletePhoto(string $photoPath): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($photoPath) && ! $disk->delete($photoPath)) {
            throw new RuntimeException('Foto profil gagal dihapus dari penyimpanan.');
        }
    }
}
