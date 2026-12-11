<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Hapus constructor ini
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'admin']);
    // }

    public function index(Request $request)
{
    $query = Siswa::query();

    // Filter berdasarkan status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Search (nama, NIS, kelas)
    if ($request->filled('search')) {
        $q = $request->search;
        $query->where(function ($sub) use ($q) {
            $sub->where('nama', 'like', "%{$q}%")
                ->orWhere('nis', 'like', "%{$q}%")
                ->orWhere('kelas', 'like', "%{$q}%");
        });
    }

    $siswas = $query->latest()->get();

    return view('siswa.index', compact('siswas'));
}

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|unique:siswas',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string',
            'jurusan' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string',
            'email' => 'nullable|email|unique:siswas',
            'tanggal_lahir' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/siswa'), $filename);
            $data['foto'] = 'uploads/siswa/' . $filename;
        }

        Siswa::create($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('peminjamen.book');
        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|string|unique:siswas,nis,' . $siswa->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string',
            'jurusan' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string',
            'email' => 'nullable|email|unique:siswas,email,' . $siswa->id,
            'tanggal_lahir' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($siswa->foto && file_exists(public_path($siswa->foto))) {
                unlink(public_path($siswa->foto));
            }
            
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/siswa'), $filename);
            $data['foto'] = 'uploads/siswa/' . $filename;
        }

        $siswa->update($data);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil diupdate!');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto && file_exists(public_path($siswa->foto))) {
            unlink(public_path($siswa->foto));
        }

        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil dihapus!');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $siswas = Siswa::where('nama', 'like', "%{$query}%")
            ->orWhere('nis', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'nis', 'nama', 'kelas']);

        return response()->json($siswas);
    }
}