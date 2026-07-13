@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Anggota</h1>
        <p class="page-description">Lihat semua anggota perpustakaan dan tambahkan anggota baru dari data siswa.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a class="btn" href="/admin/anggota/create">Tambah Anggota</a>
        <a class="btn" href="/admin/anggota/cetak" style="background-color: #28a745;">Cetak Semua Kartu</a>
    </div>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>Username</th><th>Nama</th><th>No. Telp</th><th>Alamat</th><th>Kelas</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($anggota as $a)
            <tr>
                <td>{{ $a->username_anggota }}</td>
                <td>{{ $a->siswa->nama_siswa ?? '-' }}</td>
                <td>{{ $a->siswa->no_telp ?? '-' }}</td>
                <td>{{ $a->siswa->alamat ?? '-' }}</td>
                <td>{{ $a->siswa->kelas ?? '-' }}</td>
                <td style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="/admin/anggota/{{ $a->id_anggota }}/cetak" class="btn" style="padding: 5px 10px; font-size: 12px; background-color: #17a2b8;">Cetak</a>
                    <a href="/admin/anggota/{{ $a->id_anggota }}/edit" class="btn" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                    <form method="post" action="/admin/anggota/{{ $a->id_anggota }}" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="padding: 5px 10px; font-size: 12px; background-color: #dc3545;" onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection