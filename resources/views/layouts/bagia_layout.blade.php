<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tentang Saya & Proyek - Kadek Bagiantara Putra')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f19] text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Navbar Atas -->
    <nav class="bg-[#0b0f19] border-b border-slate-800/80 px-6 py-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <span class="bg-lime-400 text-[#0b0f19] font-mono font-extrabold text-xs px-2 py-1 rounded">
                    &gt;_
                </span>
                <span class="font-bold text-lg tracking-tight text-white">
                    Kadek <span class="text-lime-400">Bagiantara</span>
                </span>
            </div>
            <a href="{{ url('/') }}" class="text-xs font-semibold text-slate-400 hover:text-lime-400 transition">
                &larr; Kembali ke Portal
            </a>
        </div>
    </nav>

    <!-- Konten Utama (Diisi oleh bagia.blade.php lewat @section('content')) -->
    <main class="max-w-5xl w-full mx-auto px-6 py-8 space-y-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center text-xs text-slate-500 py-6 border-t border-slate-900">
        UAS Pengembangan Web &mdash; Kadek Bagiantara Putra (2413231012)
    </footer>

</body>
</html>