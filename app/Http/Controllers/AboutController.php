<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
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

        return view('about', compact('profil'));
    }
}