<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Profil & Proyek - Widi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between">

    <nav class="bg-slate-900 border-b border-slate-800 px-6 py-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-sm font-bold text-indigo-400 hover:text-indigo-300 transition">
                &larr; Kembali ke Portal Kelompok
            </a>
            <span class="text-xs bg-indigo-500/20 text-indigo-300 px-3 py-1 rounded-full border border-indigo-500/30">
                Kelompok 5
            </span>
        </div>
    </nav>

    <main class="max-w-4xl w-full mx-auto px-6 py-10 space-y-8">
        @yield('content')
    </main>

    <footer class="text-center text-xs text-slate-500 py-6 border-t border-slate-900">
        UAS Pengembangan Web &mdash; I Nyoman Widiantara (2413231008)
    </footer>

</body>
</html>