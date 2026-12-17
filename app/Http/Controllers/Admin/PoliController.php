<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(): View
    {
        $polis = Poli::query()
            ->withCount('dokters')
            ->orderBy('nama_poli')
            ->paginate(10);

        return view('admin.polis.index', compact('polis'));
    }

    public function create(): View
    {
        return view('admin.polis.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_poli' => ['required', 'string', 'max:100', 'unique:polis,nama_poli'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_poli.required' => 'Nama poli wajib diisi.',
            'nama_poli.max' => 'Nama poli maksimal 100 karakter.',
            'nama_poli.unique' => 'Nama poli sudah ada.',
        ]);

        Poli::query()->create($validated);

        return redirect()->route('polis.index')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function edit(Poli $poli): View
    {
        return view('admin.polis.edit', compact('poli'));
    }

    public function update(Request $request, Poli $poli): RedirectResponse
    {
        $validated = $request->validate([
            'nama_poli' => ['required', 'string', 'max:100', 'unique:polis,nama_poli,'.$poli->id],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_poli.required' => 'Nama poli wajib diisi.',
            'nama_poli.unique' => 'Nama poli sudah digunakan.',
        ]);

        $poli->update($validated);

        return redirect()->route('polis.index')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        $poli->delete();

        return redirect()->route('polis.index')
            ->with('success', 'Data poli berhasil dihapus.');
    }
}
