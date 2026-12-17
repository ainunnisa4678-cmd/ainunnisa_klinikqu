<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(Request $request): View
    {
        $polis = Poli::query()->orderBy('nama_poli')->get();

        $dokters = Dokter::query()
            ->with('poli')
            ->when($request->filled('poli_id'), fn ($q) => $q->where('poli_id', $request->integer('poli_id')))
            ->orderBy('nama_dokter')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dokters.index', compact('dokters', 'polis'));
    }

    public function create(): View
    {
        $polis = Poli::query()->orderBy('nama_poli')->get();

        return view('admin.dokters.create', compact('polis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'nama_dokter' => ['required', 'string', 'max:150'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ], [
            'poli_id.required' => 'Poli wajib dipilih.',
            'poli_id.exists' => 'Poli tidak ditemukan.',
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
        ]);

        Dokter::query()->create($validated);

        return redirect()->route('dokters.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter): View
    {
        $polis = Poli::query()->orderBy('nama_poli')->get();

        return view('admin.dokters.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, Dokter $dokter): RedirectResponse
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'nama_dokter' => ['required', 'string', 'max:150'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ], [
            'poli_id.required' => 'Poli wajib dipilih.',
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
        ]);

        $dokter->update($validated);

        return redirect()->route('dokters.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        $dokter->delete();

        return redirect()->route('dokters.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
