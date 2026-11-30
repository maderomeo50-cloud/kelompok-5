<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Saya - {{ $profil['nama'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Navbar -->
    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-lg font-bold text-indigo-400 hover:text-indigo-300 transition">
                &larr; Kembali ke Beranda
            </a>
            <span class="text-xs bg-indigo-500/20 text-indigo-300 px-3 py-1 rounded-full border border-indigo-500/30">
                {{ $profil['kelompok'] }}
            </span>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-4xl w-full mx-auto px-6 py-12">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">
            
            <!-- Header Profil -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800 pb-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">
                        Profil Pengembang
                    </span>
                    <h1 class="text-2xl md:text-3xl font-bold text-white mt-1">
                        {{ $profil['nama'] }}
                    </h1>
                    <p class="text-slate-400 text-sm mt-1">
                        NIM: {{ $profil['nim'] }} &bull; Program Studi {{ $profil['prodi'] }}
                    </p>
                </div>
                <div class="bg-slate-950 border border-slate-800 px-4 py-2 rounded-xl text-sm text-emerald-400 font-medium w-fit">
                    {{ $profil['peran'] }}
                </div>
            </div>

            <!-- Deskripsi & Kampus -->
            <div class="mt-6 space-y-4">
                <p class="text-slate-300 leading-relaxed">
                    {{ $profil['deskripsi'] }}
                </p>
                <div class="bg-slate-950/70 border border-slate-800/80 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Institusi Pendidikan</p>
                    <p class="text-sm font-semibold text-white mt-0.5">{{ $profil['kampus'] }}</p>
                </div>
            </div>

            <!-- Hobi & Media Sosial -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div>
                    <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Hobi & Minat</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($profil['hobi'] as $item)
                            <span class="bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-1.5 rounded-lg">
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Kontak & Sosial Media</h2>
                    <div class="space-y-2 text-sm">
                        <p class="text-slate-300">
                            <span class="text-slate-500">GitHub:</span> 
                            <a href="https://github.com/{{ $profil['github'] }}" target="_blank" class="text-indigo-400 hover:underline">
                                github.com/{{ $profil['github'] }}
                            </a>
                        </p>
                        <p class="text-slate-300">
                            <span class="text-slate-500">Instagram:</span> 
                            <span class="text-indigo-400">{{ $profil['instagram'] }}</span>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-slate-500 py-6 border-t border-slate-900">
        UAS Pengembangan Web &mdash; {{ $profil['kelompok'] }}
    </footer>

</body>
</html>