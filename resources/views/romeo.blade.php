@extends('layouts.romeo_layout')

@section('title', 'Tentang Saya & Proyek - ' . $profil['nama'])

@section('content')
    <!-- Notifikasi Sukses -->
    @if (session('success'))
        <div class="bg-[#a3e635]/10 border border-[#a3e635]/40 text-[#a3e635] px-4 py-3 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Kartu Biodata Singkat -->
    <section class="bg-[#111827] border border-[#1f2937] rounded-2xl p-6 shadow-xl">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#1f2937] pb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#a3e635]">Profil Anggota</span>
                <h1 class="text-2xl font-bold text-white mt-1">{{ $profil['nama'] }}</h1>
                <p class="text-slate-400 text-sm mt-1">NIM: {{ $profil['nim'] }} &bull; {{ $profil['prodi'] }} &bull; {{ $profil['kampus'] }}</p>
            </div>
            <span class="bg-[#0b0f19] border border-[#1f2937] px-4 py-2 rounded-xl text-sm text-[#a3e635] font-semibold w-fit">
                {{ $profil['peran'] }}
            </span>
        </div>

        <p class="text-slate-300 text-sm leading-relaxed mt-4">{{ $profil['deskripsi'] }}</p>

        <div class="flex flex-wrap items-center justify-between gap-4 mt-5 pt-4 border-t border-[#1f2937] text-xs text-slate-400">
            <div class="flex flex-wrap gap-2">
                @foreach ($profil['hobi'] as $item)
                    <span class="bg-[#0b0f19] border border-[#1f2937] text-slate-300 px-3 py-1 rounded-lg">{{ $item }}</span>
                @endforeach
            </div>
            <div>
                GitHub: <a href="https://github.com/{{ $profil['github'] }}" target="_blank" class="text-[#a3e635] font-semibold hover:underline">@ {{ $profil['github'] }}</a>
            </div>
        </div>
    </section>

    <!-- Bagian CRUD: Form Tambah Proyek (Create) -->
    <section class="bg-[#111827] border border-[#1f2937] rounded-2xl p-6 shadow-xl">
        <h2 class="text-lg font-bold text-white mb-4">Tambah Daftar Proyek / Karya</h2>

        <form action="{{ route('romeo.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Judul Proyek</label>
                    <input type="text" name="judul" required placeholder="Contoh: Aplikasi Web WRB.Store"
                        class="w-full bg-[#0b0f19] border border-[#1f2937] rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#a3e635]">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Kategori</label>
                    <select name="kategori" class="w-full bg-[#0b0f19] border border-[#1f2937] rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#a3e635]">
                        <option value="Web Development">Web Development</option>
                        <option value="Mobile App (Flutter)">Mobile App (Flutter)</option>
                        <option value="Quality Assurance (QA)">Quality Assurance (QA)</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="2" required placeholder="Jelaskan fitur utama atau teknologi yang digunakan..."
                    class="w-full bg-[#0b0f19] border border-[#1f2937] rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#a3e635]"></textarea>
            </div>
            <button type="submit" class="bg-[#a3e635] hover:opacity-90 text-[#0b0f19] text-sm font-bold px-5 py-2.5 rounded-lg transition">
                + Simpan Proyek
            </button>
        </form>
    </section>

    <!-- Bagian CRUD: Daftar Data Proyek (Read, Update, Delete) -->
    <section class="space-y-4">
        <h2 class="text-lg font-bold text-white">Daftar Proyek Saya ({{ $projects->count() }})</h2>

        @forelse ($projects as $project)
            <div class="bg-[#111827] border border-[#1f2937] rounded-2xl p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div>
                        <span class="text-xs bg-[#a3e635]/10 text-[#a3e635] font-semibold px-2.5 py-0.5 rounded-md border border-[#a3e635]/30">
                            {{ $project->kategori }}
                        </span>
                        <h3 class="text-base font-bold text-white mt-2">{{ $project->judul }}</h3>
                        <p class="text-sm text-slate-400 mt-1">{{ $project->deskripsi }}</p>
                    </div>

                    <!-- Tombol Hapus (Delete) -->
                    <form action="{{ route('romeo.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 px-3 py-1.5 rounded-lg transition">
                            Hapus
                        </button>
                    </form>
                </div>

                <!-- Form Edit (Update) -->
                <details class="border-t border-[#1f2937] pt-3">
                    <summary class="text-xs text-[#a3e635] font-semibold cursor-pointer hover:underline select-none">
                        Edit Data Proyek
                    </summary>
                    <form action="{{ route('romeo.update', $project->id) }}" method="POST" class="mt-3 space-y-3 bg-[#0b0f19] p-4 rounded-xl border border-[#1f2937]">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="judul" value="{{ $project->judul }}" required
                                class="w-full bg-[#111827] border border-[#1f2937] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-[#a3e635]">
                            <select name="kategori" class="w-full bg-[#111827] border border-[#1f2937] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-[#a3e635]">
                                <option value="Web Development" {{ $project->kategori == 'Web Development' ? 'selected' : '' }}>Web Development</option>
                                <option value="Mobile App (Flutter)" {{ $project->kategori == 'Mobile App (Flutter)' ? 'selected' : '' }}>Mobile App (Flutter)</option>
                                <option value="Quality Assurance (QA)" {{ $project->kategori == 'Quality Assurance (QA)' ? 'selected' : '' }}>Quality Assurance (QA)</option>
                                <option value="UI/UX Design" {{ $project->kategori == 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
                            </select>
                        </div>
                        <textarea name="deskripsi" rows="2" required
                            class="w-full bg-[#111827] border border-[#1f2937] rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-[#a3e635]">{{ $project->deskripsi }}</textarea>
                        <button type="submit" class="bg-[#a3e635] hover:opacity-90 text-[#0b0f19] text-xs font-bold px-4 py-2 rounded-lg transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </details>
            </div>
        @empty
            <div class="bg-[#111827]/60 border border-dashed border-[#1f2937] rounded-2xl p-8 text-center text-sm text-slate-500">
                Belum ada data proyek yang ditambahkan. Silakan isi form di atas.
            </div>
        @endforelse
    </section>
@endsection