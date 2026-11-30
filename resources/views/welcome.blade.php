<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Anggota Kelompok 5 - WRB.Store</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #0b111e;
            color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .main-card {
            background-color: #131c2e;
            border: 1px solid #1e293b;
            border-radius: 16px;
            max-width: 780px;
            width: 100%;
            padding: 40px 44px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }
        .badge {
            display: inline-block;
            background-color: rgba(163, 230, 53, 0.12);
            color: #a3e635;
            border: 1px solid rgba(163, 230, 53, 0.25);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 18px;
        }
        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #94a3b8;
            font-size: 14.5px;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .subtitle strong {
            color: #ffffff;
            font-weight: 600;
        }
        .member-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 32px;
        }
        .member-card {
            display: block;
            background-color: #192438;
            border: 1px solid #26354f;
            border-radius: 12px;
            padding: 20px 24px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .member-card:hover {
            border-color: #a3e635;
            background-color: #1e2b42;
            transform: translateY(-2px);
        }
        .member-nim {
            color: #a3e635;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .member-name {
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .member-prodi {
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .member-link {
            color: #a3e635;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .divider {
            border: 0;
            border-top: 1px solid #1e293b;
            margin-bottom: 24px;
        }
        .footer-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .app-info {
            color: #94a3b8;
            font-size: 13.5px;
        }
        .app-info strong {
            color: #ffffff;
        }
        .btn-primary {
            background-color: #a3e635;
            color: #0f172a;
            font-size: 14px;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #bef264;
        }
    </style>
</head>
<body>
    <div class="main-card">
        <span class="badge">PROJECT UAS • KELOMPOK 5</span>
        <h1>Profil Anggota Kelompok 5</h1>
        <p class="subtitle">
            Silakan pilih profil anggota di bawah ini untuk melihat halaman <em>About</em> masing-masing, atau langsung masuk ke aplikasi utama <strong>WRB.Store</strong>.
        </p>

        <div class="member-list">
            <!-- Kartu 1: Made Romeo -->
            <a href="{{ url('/romeo') }}" class="member-card">
                <div class="member-nim">NIM: 2413231023</div>
                <div class="member-name">Made Romeo</div>
                <div class="member-prodi">Informatika • UHN I Gusti Bagus Sugriwa</div>
                <div class="member-link">Lihat About Saya &rarr;</div>
            </a>

            <!-- Kartu 2: Kadek Bagiantara Putra -->
            <a href="{{ url('/bagia') }}" class="member-card">
                <div class="member-nim">NIM: Isi NIM Kamu</div>
                <div class="member-name">Kadek Bagiantara Putra</div>
                <div class="member-prodi">Informatika • UHN I Gusti Bagus Sugriwa</div>
                <div class="member-link">Lihat About Saya &rarr;</div>
            </a>

            <!-- Kartu 3: Tambah Anggota Lain (Salin blok <a> ini jika ada anggota ke-3 dst.) -->
            <a href="{{ url('/anggota3') }}" class="member-card">
                <div class="member-nim">NIM: Isi NIM Teman</div>
                <div class="member-name">Nama Anggota 3</div>
                <div class="member-prodi">Informatika • UHN I Gusti Bagus Sugriwa</div>
                <div class="member-link">Lihat About Saya &rarr;</div>
            </a>
        </div>

        <hr class="divider">

        <div class="footer-bar">
            <div class="app-info">
                Aplikasi Utama: <strong>WRB.Store (Top Up Diamond)</strong>
            </div>
            <a href="{{ url('/store') }}" class="btn-primary">
                Masuk ke Web WRB.Store &rarr;
            </a>
        </div>
    </div>
</body>
</html>