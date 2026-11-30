@extends('layouts.widi_layout')

@section('title', 'Tentang Saya & Proyek - ' . $profil['nama'])

@section('content')
    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Kartu Biodata Singkat -->
    <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800 pb-5">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Profil Anggota</span>
                <h1 class="text-2xl font-bold text-white mt-1">{{ $profil['nama'] }}</h1>
                <p class="text-slate-400 text-sm mt-1">NIM: {{ $profil['nim'] }} &bull; {{ $profil['prodi'] }}</p>
            </div>
            <span class="bg-slate-950 border border-slate-800 px-4 py-2 rounded-xl text-sm text-emerald-400 font-medium w-fit">
                {{ $profil['peran'] }}
            </span>
        </div>
        <p class="text-slate-300 text-sm leading-relaxed mt-4">{{ $profil['deskripsi'] }}</p>
        <div class="flex flex-wrap items-center justify-between gap-4 mt-5 pt-4 border-t border-slate-800/80 text-xs text-slate-400">
            <div class="flex flex-wrap gap-2">
                @foreach ($profil['hobi'] as $item)
                    <span class="bg-slate-950 border border-slate-800 text-slate-300 px-3 py-1 rounded-lg">{{ $item }}</span>
                @endforeach
            </div>
            <div>
                GitHub: <a href="https://github.com/{{ $profil['github'] }}" target="_blank" class="text-indigo-400 hover:underline">@ {{ $profil['github'] }}</a>
            </div>
        </div>
    </section>

    <!-- Bagian CRUD: Form Tambah Proyek -->
    <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-lg">
        <h2 class="text-lg font-bold text-white mb-4">Tambah Daftar Proyek / Karya</h2>

        <form action="{{ route('widi.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Judul Proyek</label>
                    <input type="text" name="judul" required placeholder="Contoh: Sistem Informasi Alumni"
                        class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Kategori</label>
                    <select name="kategori" class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-indigo-500">
                        <option value="Web Development">Web Development</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="Mobile App">Mobile App</option>
                        <option value="Jaringan & Hardware">Jaringan & Hardware</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" required placeholder="Jelaskan fitur atau teknologi yang digunakan..."
                    class="w-full bg-slate-950 border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:outline-none focus:border-indigo-500"></textarea>
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                + Simpan Proyek
            </button>
        </form>
    </section>

    <!-- Bagian CRUD: Daftar Data Proyek (Read, Update, Delete) -->
    <section class="space-y-4">
        <h2 class="text-lg font-bold text-white">Daftar Proyek Saya ({{ $projects->count() }})</h2>

        @forelse ($projects as $project)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div>
                        <span class="text-xs bg-indigo-500/20 text-indigo-300 px-2.5 py-0.5 rounded-md border border-indigo-500/30">
                            {{ $project->kategori }}
                        </span>
                        <h3 class="text-base font-bold text-white mt-2">{{ $project->judul }}</h3>
                        <p class="text-sm text-slate-400 mt-1">{{ $project->deskripsi }}</p>
                    </div>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('widi.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 px-3 py-1.5 rounded-lg transition">
                            Hapus
                        </button>
                    </form>
                </div>

                <!-- Form Edit (Update) -->
                <details class="border-t border-slate-800 pt-3">
                    <summary class="text-xs text-amber-400 cursor-pointer hover:underline select-none">
                        Edit Data Proyek
                    </summary>
                    <form action="{{ route('widi.update', $project->id) }}" method="POST" class="mt-3 space-y-3 bg-slate-950 p-4 rounded-xl border border-slate-800">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="judul" value="{{ $project->judul }}" required
                                class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-sm text-white">
                            <input type="text" name="kategori" value="{{ $project->kategori }}" required
                                class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-sm text-white">
                        </div>
                        <textarea name="deskripsi" rows="2" required
                            class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-1.5 text-sm text-white">{{ $project->deskripsi }}</textarea>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold px-4 py-2 rounded-lg transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </details>
            </div>
        @empty
            <div class="bg-slate-900/50 border border-dashed border-slate-800 rounded-2xl p-8 text-center text-sm text-slate-500">
                Belum ada data proyek yang ditambahkan. Silakan isi form di atas.
            </div>
        @endforelse
    </section>
@endsection