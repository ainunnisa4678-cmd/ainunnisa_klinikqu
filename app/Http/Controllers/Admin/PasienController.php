<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(): View
    {
        $pasiens = Pasien::query()
            ->with('user')
            ->withCount('reservasis')
            ->latest()
            ->paginate(10);

        return view('admin.pasiens.index', compact('pasiens'));
    }

    public function edit(Pasien $pasien): View
    {
        $pasien->load('user');

        return view('admin.pasiens.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pasien->user_id)],
            'no_identitas' => ['required', 'string', 'max:30', Rule::unique('pasiens', 'no_identitas')->ignore($pasien->id)],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama pasien wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'no_identitas.required' => 'Nomor identitas wajib diisi.',
            'no_identitas.unique' => 'Nomor identitas sudah terdaftar.',
        ]);

        DB::transaction(function () use ($pasien, $validated) {
            $pasien->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $pasien->update([
                'no_identitas' => $validated['no_identitas'],
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
            ]);
        });

        return redirect()->route('admin.pasiens.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        $pasien->user->delete();

        return redirect()->route('admin.pasiens.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
