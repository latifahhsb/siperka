<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    public const STATUS = ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'];

    // READ: daftar peminjaman milik user (cari, filter status & tanggal, pagination)
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = $request->query('status');
        $tanggal = $request->query('tanggal');

        $peminjamans = $request->user()->peminjamans()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_peminjam', 'like', "%{$search}%")
                      ->orWhere('nama_ruangan', 'like', "%{$search}%");
                });
            })
            ->when($status && in_array($status, self::STATUS, true), fn ($query) => $query->where('status', $status))
            ->when($tanggal, fn ($query) => $query->whereDate('tanggal', $tanggal))
            ->latest('tanggal')
            ->latest('waktu_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', [
            'peminjamans' => $peminjamans,
            'search' => $search,
            'status' => $status,
            'tanggal' => $tanggal,
            'statusList' => self::STATUS,
        ]);
    }

    // CREATE: menampilkan form tambah data
    public function create()
    {
        return view('peminjaman.create', ['statusList' => self::STATUS]);
    }

    // CREATE: menyimpan data baru ke database
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $request->user()->peminjamans()->create($data);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    // READ: detail satu peminjaman
    public function show(Request $request, $id)
    {
        $peminjaman = $this->findOwned($request, $id);

        return view('peminjaman.show', compact('peminjaman'));
    }

    // UPDATE: menampilkan form edit
    public function edit(Request $request, $id)
    {
        $peminjaman = $this->findOwned($request, $id);

        return view('peminjaman.edit', [
            'peminjaman' => $peminjaman,
            'statusList' => self::STATUS,
        ]);
    }

    // UPDATE: menyimpan perubahan ke database
    public function update(Request $request, $id)
    {
        $peminjaman = $this->findOwned($request, $id);

        $data = $request->validate($this->rules());

        $peminjaman->update($data);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    // DELETE: menghapus data dari database
    public function destroy(Request $request, $id)
    {
        $peminjaman = $this->findOwned($request, $id);

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    // Hanya boleh mengakses data milik user sendiri (selain itu 404)
    private function findOwned(Request $request, $id): Peminjaman
    {
        return $request->user()->peminjamans()->findOrFail($id);
    }

    private function rules(): array
    {
        return [
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'nama_ruangan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['required', 'date_format:H:i', 'after:waktu_mulai'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'status' => ['required', Rule::in(self::STATUS)],
        ];
    }
}
