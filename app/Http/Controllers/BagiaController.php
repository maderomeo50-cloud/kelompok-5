<?php

namespace App\Http\Controllers;

use App\Models\BagiaProject;
use Illuminate\Http\Request;

class BagiaController extends Controller
{
    public function index()
    {
        $profil = [
            'nama' => 'Kadek Bagiantara Putra',
            'nim' => '2413231012',
            'prodi' => 'Informatika',
            'kampus' => 'Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar',
            'kelompok' => 'Kelompok 5',
            'peran' => 'Backend & Database Developer',
            'deskripsi' => 'Mahasiswa Informatika yang berfokus pada pengembangan aplikasi web berbasis PHP, Laravel, dan manajemen basis data relasional.',
            'hobi' => ['Coding & Web Dev', 'Database Design', 'Eksplorasi Teknologi'],
            'github' => 'bagiantara',
        ];

        $projects = BagiaProject::latest()->get();

        return view('bagia', compact('profil', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        BagiaProject::create($validated);

        return redirect()->route('bagia')
            ->with('success', 'Proyek baru berhasil ditambahkan!');
    }

    public function update(Request $request, BagiaProject $project)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        $project->update($validated);

        return redirect()->route('bagia')
            ->with('success', 'Data proyek berhasil diperbarui!');
    }

    public function destroy(BagiaProject $project)
    {
        $project->delete();

        return redirect()->route('bagia')
            ->with('success', 'Data proyek berhasil dihapus!');
    }
}