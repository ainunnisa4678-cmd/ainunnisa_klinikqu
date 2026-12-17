<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('pasien');

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user()->load('pasien');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($user->isPasien()) {
            $pasienId = $user->pasien?->id;
            $rules['no_identitas'] = ['required', 'string', 'max:30', Rule::unique('pasiens', 'no_identitas')->ignore($pasienId)];
            $rules['tanggal_lahir'] = ['nullable', 'date'];
            $rules['jenis_kelamin'] = ['nullable', 'in:Laki-laki,Perempuan'];
            $rules['alamat'] = ['nullable', 'string', 'max:1000'];
            $rules['no_telepon'] = ['nullable', 'string', 'max:20'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'no_identitas.required' => 'Nomor identitas wajib diisi.',
            'no_identitas.unique' => 'Nomor identitas sudah terdaftar.',
        ]);

        DB::transaction(function () use ($user, $validated) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $user->update($userData);

            if ($user->isPasien()) {
                Pasien::query()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'no_identitas' => $validated['no_identitas'],
                        'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                        'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                        'alamat' => $validated['alamat'] ?? null,
                        'no_telepon' => $validated['no_telepon'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
