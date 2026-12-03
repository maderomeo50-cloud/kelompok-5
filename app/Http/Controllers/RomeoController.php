<?php

namespace App\Http\Controllers;

use App\Models\RomeoProject;
use Illuminate\Http\Request;

class RomeoController extends Controller
{
    public function index()
    {
        $profil = [
            'nama' => 'Made Romeo',
            'nim' => '2413231023',
            'prodi' => 'Informatika',
            'kampus' => 'Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar',
            'kelompok' => 'Kelompok 5',
            'peran' => 'Full-Stack Web Developer & QA',
            'deskripsi' => 'Mahasiswa Informatika yang berfokus pada pengembangan aplikasi web berbasis Laravel, PHP, dan Flutter serta pengujian kualitas perangkat lunak.',
            'hobi' => ['Coding & Web Dev', 'Mobile Legends', 'Desain UI/UX'],
            'github' => 'maderomeo50-cloud',
        ];

        $projects = RomeoProject::latest()->get();

        return view('romeo', compact('profil', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        RomeoProject::create($validated);

        return redirect()->route('romeo')
            ->with('success', 'Proyek baru berhasil ditambahkan!');
    }

    public function update(Request $request, RomeoProject $project)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'deskripsi' => 'required|string',
        ]);

        $project->update($validated);

        return redirect()->route('romeo')
            ->with('success', 'Data proyek berhasil diperbarui!');
    }

    public function destroy(RomeoProject $project)
    {
        $project->delete();

        return redirect()->route('romeo')
            ->with('success', 'Data proyek berhasil dihapus!');
    }
}