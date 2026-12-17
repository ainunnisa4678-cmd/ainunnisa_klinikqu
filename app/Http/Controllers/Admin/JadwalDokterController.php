<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalDokterController extends Controller
{
    public function index(Request $request): View
    {
        $dokters = Dokter::query()->with('poli')->orderBy('nama_dokter')->get();

        $jadwals = JadwalDokter::query()
            ->with(['dokter.poli', 'reservasi'])
            ->when($request->filled('dokter_id'), fn ($q) => $q->where('dokter_id', $request->integer('dokter_id')))
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal', $request->date('tanggal')))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jadwal_dokters.index', compact('jadwals', 'dokters'));
    }

    public function create(): View
    {
        $dokters = Dokter::query()->with('poli')->orderBy('nama_dokter')->get();

        return view('admin.jadwal_dokters.create', compact('dokters'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dokter_id' => ['required', 'integer', 'exists:dokters,id'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_pasien' => ['required', 'integer', 'min:1', 'max:200'],
        ], [
            'dokter_id.required' => 'Dokter wajib dipilih.',
            'tanggal.required' => 'Tanggal praktik wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'kuota_pasien.required' => 'Kuota pasien wajib diisi.',
            'kuota_pasien.min' => 'Kuota pasien minimal 1.',
        ]);

        JadwalDokter::query()->create($validated);

        return redirect()->route('jadwal-dokters.index')
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function edit(JadwalDokter $jadwalDokter): View
    {
        $dokters = Dokter::query()->with('poli')->orderBy('nama_dokter')->get();

        return view('admin.jadwal_dokters.edit', compact('jadwalDokter', 'dokters'));
    }

    public function update(Request $request, JadwalDokter $jadwalDokter): RedirectResponse
    {
        $validated = $request->validate([
            'dokter_id' => ['required', 'integer', 'exists:dokters,id'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota_pasien' => ['required', 'integer', 'min:1', 'max:200'],
        ], [
            'dokter_id.required' => 'Dokter wajib dipilih.',
            'tanggal.required' => 'Tanggal praktik wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'kuota_pasien.required' => 'Kuota pasien wajib diisi.',
            'kuota_pasien.min' => 'Kuota pasien minimal 1.',
        ]);

        $jadwalDokter->update($validated);

        return redirect()->route('jadwal-dokters.index')
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(JadwalDokter $jadwalDokter): RedirectResponse
    {
        $jadwalDokter->delete();

        return redirect()->route('jadwal-dokters.index')
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }
}
