<?php

namespace App\Http\Controllers;

use App\Models\WidiProject;
use Illuminate\Http\Request;

class WidiController extends Controller
{
    public function index()
    {
        $profil = [
            'nama' => 'I Nyoman Widiantara',
            'nim' => '2413231008',
            'prodi' => 'Informatika',
            'kampus' => 'Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar',
            'kelompok' => 'Kelompok 5',
            'peran' => 'Web Developer',
            'deskripsi' => 'Mahasiswa Informatika yang tertarik pada pengembangan aplikasi web berbasis PHP & Laravel serta perancangan antarmuka pengguna.',
            'hobi' => ['Bermain Game', 'Membaca Komik', 'Olahraga'],
            'instagram' => '@widiantaraa_00',
            'github' => 'widii00',
        ];

        $projects = WidiProject::latest()->get();

        return view('widi', compact('profil', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        WidiProject::create($validated);

        return redirect()->route('widi')
            ->with('success', 'Proyek baru berhasil ditambahkan!');
    }

    public function update(Request $request, WidiProject $project)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        $project->update($validated);

        return redirect()->route('widi')
            ->with('success', 'Data proyek berhasil diperbarui!');
    }

    public function destroy(WidiProject $project)
    {
        $project->delete();

        return redirect()->route('widi')
            ->with('success', 'Data proyek berhasil dihapus!');
    }
}