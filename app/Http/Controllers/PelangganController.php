<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    private const LAYANAN_OPTIONS = [
        'Potong Rambut & Blow',
        'Potong Rambut & Cuci',
        'Creambath & Hair Spa',
        'Smoothing Keratin',
        'Hair Coloring',
        'Facial & Perawatan Wajah',
        'Manicure & Pedicure',
        'Makeup & Hairdo',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $pelanggans = Pelanggan::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%")
                        ->orWhere('layanan', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%")
                        ->orWhere('jenis_kelamin', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalPelanggan = Pelanggan::count();

        return view('pelanggan.index', compact('pelanggans', 'totalPelanggan', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pelanggan.create', [
            'layananOptions' => self::LAYANAN_OPTIONS,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePelanggan($request);

        try {
            Pelanggan::create($validated);

            return redirect()
                ->route('pelanggan.index')
                ->with('success', 'Data pelanggan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data pelanggan. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan): RedirectResponse
    {
        return redirect()->route('pelanggan.edit', $pelanggan);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan): View
    {
        return view('pelanggan.edit', [
            'pelanggan' => $pelanggan,
            'layananOptions' => self::LAYANAN_OPTIONS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $validated = $this->validatePelanggan($request);

        try {
            $pelanggan->update($validated);

            return redirect()
                ->route('pelanggan.index')
                ->with('success', 'Data pelanggan berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data pelanggan. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pelanggan $pelanggan): RedirectResponse
    {
        try {
            $nama = $pelanggan->nama;
            $pelanggan->delete();

            return redirect()
                ->route('pelanggan.index')
                ->with('success', "Data pelanggan \"{$nama}\" berhasil dihapus.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('pelanggan.index')
                ->with('error', 'Gagal menghapus data pelanggan. Silakan coba lagi.');
        }
    }

    /**
     * Validate customer request payload.
     *
     * @return array<string, mixed>
     */
    private function validatePelanggan(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'alamat' => ['required', 'string'],
            'layanan' => ['required', 'string', 'max:100'],
            'tanggal_daftar' => ['required', 'date'],
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'nama.max' => 'Nama pelanggan maksimal 100 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'no_hp.regex' => 'Format nomor HP tidak valid (gunakan 8–20 karakter angka, spasi, +, -, atau tanda kurung).',
            'alamat.required' => 'Alamat wajib diisi.',
            'layanan.required' => 'Layanan salon wajib diisi.',
            'layanan.max' => 'Layanan maksimal 100 karakter.',
            'tanggal_daftar.required' => 'Tanggal daftar wajib diisi.',
            'tanggal_daftar.date' => 'Format tanggal daftar tidak valid.',
        ]);
    }
}
