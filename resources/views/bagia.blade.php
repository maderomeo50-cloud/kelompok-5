@extends('layouts.bagia_layout')

@section('title', 'Tentang Saya & Proyek - ' . $profil['nama'])

@section('content')
    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="bg-lime-400/10 border border-lime-400/40 text-lime-300 px-4 py-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Kartu Profil Anggota -->
    <section class="bg-[#111827]/70 border border-slate-700/80 rounded-2xl p-7">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-lime-400">PROFIL ANGGOTA</span>
                <h1 class="text-2xl md:text-3xl font-bold text-white mt-1">{{ $profil['nama'] }}</h1>
                <p class="text-slate-400 text-sm mt-1">
                    NIM: {{ $profil['nim'] }} &bull; {{ $profil['prodi'] }} &bull; {{ $profil['kampus'] }}
                </p>
            </div>
            <span class="border border-slate-600 bg-[#0b0f19] px-4 py-2 rounded-xl text-sm text-lime-400 font-semibold w-fit">
                {{ $profil['peran'] }}
            </span>
        </div>

        <p class="text-slate-300 text-sm leading-relaxed py-6 border-b border-slate-800">
            {{ $profil['deskripsi'] }}
        </p>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-5 text-xs">
            <div class="flex flex-wrap gap-2">
                @foreach ($profil['hobi'] as $item)
                    <span class="border border-slate-700 bg-[#0b0f19] text-slate-200 px-3.5 py-1.5 rounded-lg">
                        {{ $item }}
                    </span>
                @endforeach
            </div>
            <div class="text-slate-400">
                GitHub: <a href="https://github.com/{{ $profil['github'] }}" target="_blank" class="text-lime-400 hover:underline font-medium">@ {{ $profil['github'] }}</a>
            </div>
        </div>
    </section>

    <!-- Form Tambah Proyek (Create) -->
    <section class="bg-[#111827]/70 border border-slate-700/80 rounded-2xl p-7">
        <h2 class="text-lg font-bold text-white mb-5">Tambah Daftar Proyek / Karya</h2>

        <form action="{{ route('bagia.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-2">Judul Proyek</label>
                    <input type="text" name="judul" required placeholder="Contoh: Aplikasi Web WRB.Store"
                        class="w-full bg-[#0b0f19] border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-lime-400">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-2">Kategori</label>
                    <select name="kategori"
                        class="w-full bg-[#0b0f19] border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-lime-400">
                        <option value="Web Development">Web Development</option>
                        <option value="Database & Backend">Database & Backend</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="Mobile App">Mobile App</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs text-slate-400 mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" required placeholder="Jelaskan fitur utama atau teknologi yang digunakan..."
                    class="w-full bg-[#0b0f19] border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-lime-400"></textarea>
            </div>

            <button type="submit" class="bg-lime-400 hover:bg-lime-300 text-[#0b0f19] text-sm font-bold px-5 py-2.5 rounded-xl transition">
                + Simpan Proyek
            </button>
        </form>
    </section>

    <!-- Daftar Proyek (Read, Update, Delete) -->
    <section class="space-y-4">
        <h2 class="text-lg font-bold text-white">Daftar Proyek Saya ({{ $projects->count() }})</h2>

        @forelse ($projects as $project)
            <div class="bg-[#111827]/70 border border-slate-700/80 rounded-2xl p-6 space-y-4">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div>
                        <span class="text-xs bg-lime-400/15 text-lime-400 px-3 py-1 rounded-md border border-lime-400/30 font-medium">
                            {{ $project->kategori }}
                        </span>
                        <h3 class="text-base font-bold text-white mt-2.5">{{ $project->judul }}</h3>
                        <p class="text-sm text-slate-400 mt-1">{{ $project->deskripsi }}</p>
                    </div>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('bagia.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 px-3.5 py-1.5 rounded-lg transition">
                            Hapus
                        </button>
                    </form>
                </div>

                <!-- Form Edit (Update) -->
                <details class="border-t border-slate-800 pt-3">
                    <summary class="text-xs text-lime-400 cursor-pointer hover:underline select-none">
                        Edit Data Proyek
                    </summary>
                    <form action="{{ route('bagia.update', $project->id) }}" method="POST" class="mt-3 space-y-3 bg-[#0b0f19] p-4 rounded-xl border border-slate-800">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="judul" value="{{ $project->judul }}" required
                                class="w-full bg-[#111827] border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:border-lime-400 focus:outline-none">
                            <input type="text" name="kategori" value="{{ $project->kategori }}" required
                                class="w-full bg-[#111827] border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:border-lime-400 focus:outline-none">
                        </div>
                        <textarea name="deskripsi" rows="2" required
                            class="w-full bg-[#111827] border border-slate-700 rounded-lg px-3.5 py-2 text-sm text-white focus:border-lime-400 focus:outline-none">{{ $project->deskripsi }}</textarea>
                        <button type="submit" class="bg-lime-400 hover:bg-lime-300 text-[#0b0f19] text-xs font-bold px-4 py-2 rounded-lg transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </details>
            </div>
        @empty
            <div class="bg-[#111827]/40 border border-dashed border-slate-800 rounded-2xl p-8 text-center text-sm text-slate-500">
                Belum ada data proyek yang ditambahkan. Silakan isi form di atas.
            </div>
        @endforelse
    </section>
@endsection