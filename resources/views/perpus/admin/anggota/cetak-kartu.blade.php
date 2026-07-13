<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Anggota - {{ $anggota->id_anggota }}</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .card-container {
            width: 350px;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            padding: 20px;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            margin: 20px auto;
            page-break-after: always;
        }
        .card-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.1;
            font-size: 80px;
            transform: rotate(-20deg);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-content {
            position: relative;
            z-index: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-header {
            border-bottom: 2px solid rgba(255,255,255,0.5);
            padding-bottom: 10px;
        }
        .card-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }
        .card-subtitle {
            font-size: 12px;
            opacity: 0.9;
            margin: 3px 0 0 0;
        }
        .card-member-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .info-row {
            display: flex;
            margin: 5px 0;
            font-size: 14px;
        }
        .info-label {
            font-weight: bold;
            width: 80px;
        }
        .info-value {
            flex: 1;
        }
        .card-footer {
            border-top: 2px solid rgba(255,255,255,0.5);
            padding-top: 8px;
            font-size: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .member-badge {
            display: inline-block;
            background-color: rgba(255,255,255,0.2);
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
        }
        .no-print {
            display: flex;
            gap: 10px;
            margin: 20px;
            justify-content: center;
        }
        .btn {
            padding: 10px 20px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: #764ba2;
        }
        .btn-secondary {
            background-color: #666;
        }
        .btn-secondary:hover {
            background-color: #555;
        }
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none;
            }
            .card-container {
                margin: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="card-container">
        <div class="card-background">📚</div>
        <div class="card-content">
            <div class="card-header">
                <p class="card-title">KARTU ANGGOTA</p>
                <p class="card-subtitle">Perpustakaan Sekolah</p>
            </div>
            <div class="card-member-info">
                <div class="info-row">
                    <span class="info-label">ID:</span>
                    <span class="info-value">{{ $anggota->id_anggota }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nama:</span>
                    <span class="info-value">{{ $anggota->siswa->nama_siswa ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kelas:</span>
                    <span class="info-value">{{ $anggota->siswa->kelas ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Daftar:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($anggota->tgl_daftar)->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="card-footer">
                <span class="member-badge">Status: Aktif</span>
                <span style="font-size: 13px;">{{ date('Y') }}</span>
            </div>
        </div>
    </div>

    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak Kartu</button>
        <a href="/admin/anggota" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>
