<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Made Romeo</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #0b0f19;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            line-height: 1.65;
        }

        .card {
            max-width: 740px;
            width: 100%;
            background-color: #111827;
            border: 1px solid #1f2937;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .avatar {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            background: linear-gradient(135deg, #a3e635, #4d7c0f);
            color: #0b0f19;
            font-size: 26px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .badge {
            display: inline-block;
            background-color: rgba(163, 230, 53, 0.12);
            color: #a3e635;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 6px;
            letter-spacing: 0.4px;
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .subtitle {
            margin-top: 4px;
            font-size: 13.5px;
            color: #94a3b8;
        }

        .subtitle code {
            background-color: #1f2937;
            color: #a3e635;
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 12.5px;
        }

        hr {
            border: 0;
            border-top: 1px solid #1f2937;
            margin: 26px 0;
        }

        h2 {
            font-size: 18px;
            color: #a3e635;
            margin-bottom: 10px;
        }

        .bio {
            color: #cbd5e1;
            font-size: 15px;
            margin-bottom: 24px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .info-item {
            background-color: #1a2234;
            border: 1px solid #263147;
            border-radius: 12px;
            padding: 16px 20px;
        }

        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #a3e635;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 14.5px;
            color: #e2e8f0;
        }

        .actions {
            margin-top: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background-color: #1f2937;
            border: 1px solid #374151;
            color: #f8fafc;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            background-color: #374151;
            transform: translateY(-1px);
        }

        .btn-web {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background-color: #a3e635;
            color: #0b0f19;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-web:hover {
            background-color: #bef264;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="avatar">MR</div>
            <div>
                <span class="badge">NIM: 2413231023 • KELOMPOK 5</span>
                <h1>Halo, Ini Halaman Made Romeo</h1>
                <p class="subtitle">
                    Dibuat menggunakan <code>RomeoController</code> dan view <code>romeo.blade.php</code>
                </p>
            </div>
        </div>

        <hr>

        <h2>Tentang Saya</h2>
        <p class="bio">
            Perkenalkan, saya <strong>Made Romeo</strong> (NIM: <strong>2413231023</strong>), mahasiswa Program Studi <strong>Informatika</strong>, Fakultas Dharma Duta, <strong>Universitas Hindu Negeri I Gusti Bagus Sugriwa Denpasar</strong>[cite: 8].
        </p>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Domisili</div>
                <div class="info-value">Denpasar, Bali[cite: 8]</div>
            </div>

            <div class="info-item">
                <div class="info-label">Minat & Keahlian</div>
                <div class="info-value">Web Development (Laravel, PHP, HTML, CSS, JavaScript, MySQL), Mobile Development (Flutter), dan Software Quality Assurance[cite: 8]</div>
            </div>

            <div class="info-item">
                <div class="info-label">Pengalaman</div>
                <div class="info-value">Software Quality Assurance & Documentation Intern di Indo Dewata, serta Koordinator Divisi Perlengkapan, Dekorasi, dan Publikasi di HMJ Informatika[cite: 8]</div>
            </div>
        </div>

        <div class="actions">
            <a href="/" class="btn-back">&larr; Kembali ke Portal Kelompok 5</a>
            <a href="/topup" class="btn-web">Masuk ke Web WRB.Store &rarr;</a>
        </div>
    </div>
</body>
</html>