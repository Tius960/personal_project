<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Perpustakaan SD Negeri 51</title>
    <style>
        :root{--bg:#eef6ff;--card:#ffffff;--primary:#0f4c81;--primary-soft:#eef4fb;--text:#11334b;--muted:#556d82;--border:#d8e3ed;--accent:#4177d3;--success:#dff3e8;--danger:#f8d7da}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:linear-gradient(180deg, #f4f8ff 0%, #eef6ff 100%);color:var(--text);}
        .site-header{background:rgba(15,76,129,.95);color:#fff;padding:18px 22px;position:sticky;top:0;z-index:10;box-shadow:0 10px 30px rgba(15,76,129,.2)}
        .site-header .brand{display:flex;align-items:center;gap:16px}
        .brand-logo{width:64px;height:64px;border-radius:18px;background:#fff;padding:8px;}
        .brand-name{font-size:1.2rem;font-weight:700;letter-spacing:.02em;line-height:1.1}
        .site-nav{display:flex;gap:14px;margin-top:10px;flex-wrap:wrap}
        .site-nav a{color:rgba(255,255,255,.92);text-decoration:none;font-size:.95rem;padding:8px 12px;border-radius:999px;transition:.2s;background:rgba(255,255,255,.08)}
        .site-nav a:hover{background:rgba(255,255,255,.18)}
        .app-shell{max-width:1120px;margin:28px auto;padding:0 18px}
        .flash{background:var(--success);color:#1e4629;border:1px solid #c7e7d3;padding:14px 16px;border-radius:16px;margin-bottom:20px;}
        .text-error{color:#b42318;font-size:.9rem;margin-top:8px;display:block;}
        .page-header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:24px;flex-wrap:wrap}
        .page-header h1{margin:0;font-size:2rem;line-height:1.1}
        .page-description{color:var(--muted);max-width:720px;margin:6px 0 0;}
        .card{background:var(--card);border:1px solid var(--border);border-radius:24px;padding:28px;box-shadow:0 18px 50px rgba(15,76,129,.08);}
        .card-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-top:18px}
        a.card{display:block;color:var(--text);text-decoration:none;}
        .card h3{margin:0 0 10px;font-size:1.15rem;color:var(--primary)}
        .card p{margin:0;color:var(--muted);line-height:1.6}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 22px;border-radius:10px;border:none;background:var(--accent);color:#fff;font-weight:600;text-decoration:none;cursor:pointer;transition:.2s;box-shadow:0 4px 12px rgba(65,119,211,.25)}
        .btn:hover{transform:translateY(-2px);background:#3562ad;box-shadow:0 6px 16px rgba(65,119,211,.35)}
        label{display:block;margin-bottom:10px;font-size:.96rem;color:var(--primary);font-weight:600;letter-spacing:.3px}
        input, select, textarea{width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:10px;background:#fff;color:var(--text);font-size:.96rem;font-family:inherit;transition:.2s}
        input::placeholder, textarea::placeholder{color:#9ab1c7;}
        textarea{min-height:120px;resize:vertical;line-height:1.5}
        input:focus, select:focus, textarea:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(65,119,211,.1)}
        .form-group{margin-bottom:20px}
        .form-grid{display:grid;gap:20px}
        .form-help{display:block;font-size:.85rem;color:var(--muted);margin-top:6px;font-style:italic}
        .form-actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
        .form-actions .btn{margin-right:auto}
        table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--border);border-radius:18px;overflow:hidden;box-shadow:0 18px 40px rgba(15,76,129,.05)}
        th,td{padding:16px 14px;text-align:left;border-bottom:1px solid var(--border)}
        th{background:#f4f7fb;color:var(--primary);font-weight:700}
        tr:last-child td{border-bottom:none}
        ul.link-list{list-style:none;padding:0;margin:0;display:grid;gap:12px}
        ul.link-list li a{display:inline-flex;align-items:center;gap:10px;padding:12px 16px;border-radius:14px;background:#f7fbff;border:1px solid rgba(15,76,129,.12);color:var(--primary);text-decoration:none;transition:.2s}
        ul.link-list li a:hover{background:rgba(65,119,211,.1)}
        @media (max-width:640px){.page-header{flex-direction:column;align-items:flex-start}.site-nav{justify-content:flex-start}.form-actions{flex-direction:column}.form-actions .btn{margin-right:0;width:100%}}
    </style>
</head>
<body>
    <header class="site-header">
        <div class="brand">
            <img src="/images/logo sd.jpg" alt="Logo SDN 51" class="brand-logo">
            <div>
                <div class="brand-name">Perpustakaan SD Negeri 51</div>
            </div>
        </div>
        <nav class="site-nav">
            @if(in_array(session('role'), ['admin','kepala_sekolah']))
                <a href="/admin">Dashboard</a>
                <a href="/admin/anggota">Kelola Anggota</a>
                <a href="/buku">Kelola Buku</a>
                <a href="/peminjaman">Kelola Peminjaman</a>
                <a href="/kunjungan">Kelola Kunjungan</a>
                <a href="/logout">Logout</a>
            @elseif(session('role') === 'anggota')
                <a href="/siswa">Dashboard</a>
                <a href="/siswa/buku">Lihat Buku</a>
                <a href="/siswa/peminjaman/create">Entry Peminjaman</a>
                <a href="/siswa/kunjungan/create">Isi Kunjungan</a>
                <a href="/logout">Logout</a>
            @else
                <a href="/login">Login</a>
                <a href="/register">Daftar Anggota</a>
            @endif
        </nav>
    </header>
    <main class="app-shell">
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>