@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Peminjaman</h1>
        <p class="page-description">Catat peminjaman buku untuk anggota perpustakaan.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/peminjaman" class="form-grid">
        @csrf
        <div class="form-group">
            <label for="id_anggota">Pilih Anggota</label>
            <select name="id_anggota" id="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggota as $a)
                    <option value="{{ $a->id_anggota }}" {{ old('id_anggota') == $a->id_anggota ? 'selected' : '' }}>{{ $a->username_anggota }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="id_buku">Pilih Buku</label>
            <select name="id_buku" id="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id_buku }}" data-stock="{{ $b->jumlah_buku }}" {{ old('id_buku') == $b->id_buku ? 'selected' : '' }}>{{ $b->judul_buku }} (Tersedia: {{ $b->jumlah_buku }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="jumlah_pinjam">Jumlah Buku</label>
            <select name="jumlah_pinjam" id="jumlah_pinjam" required></select>
            <small id="stok-info" class="form-help"></small>
        </div>
        <div class="form-group">
            <label for="tgl_pinjam">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" id="tgl_pinjam" required value="{{ old('tgl_pinjam') }}">
        </div>
        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" maxlength="250" placeholder="Tambahkan catatan atau informasi khusus tentang peminjaman...">{{ old('keterangan') }}</textarea>
            <small class="form-help"><span id="char-count">0</span>/250 karakter</small>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Simpan</button>
            <a class="btn" href="/peminjaman" style="background-color:#6c757d; color: white;">Riwayat Peminjaman</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bukuSelect = document.getElementById('id_buku');
        const jumlahSelect = document.getElementById('jumlah_pinjam');
        const stokInfo = document.getElementById('stok-info');
        const keteranganTextarea = document.getElementById('keterangan');
        const charCount = document.getElementById('char-count');
        const oldJumlah = parseInt('{{ old('jumlah_pinjam', 1) }}', 10) || 1;

        // Update character count
        function updateCharCount() {
            charCount.textContent = keteranganTextarea.value.length;
        }

        keteranganTextarea.addEventListener('input', updateCharCount);
        updateCharCount();

        function updateJumlahOptions() {
            const selectedOption = bukuSelect.selectedOptions[0];
            const stock = parseInt(selectedOption?.dataset?.stock || '0', 10);
            jumlahSelect.innerHTML = '';

            if (stock > 0) {
                for (let i = 1; i <= stock; i++) {
                    const option = document.createElement('option');
                    option.value = i;
                    option.textContent = i;
                    if (i === oldJumlah) {
                        option.selected = true;
                    }
                    jumlahSelect.appendChild(option);
                }
                stokInfo.textContent = 'Stok tersedia: ' + stock + ' buku';
                stokInfo.style.color = '#1e7e34';
                jumlahSelect.disabled = false;
            } else {
                const option = document.createElement('option');
                option.textContent = 'Stok buku habis';
                option.disabled = true;
                option.selected = true;
                jumlahSelect.appendChild(option);
                stokInfo.textContent = 'Buku ini tidak tersedia untuk dipinjam.';
                stokInfo.style.color = '#b42318';
                jumlahSelect.disabled = true;
            }
        }

        bukuSelect.addEventListener('change', updateJumlahOptions);
        if (bukuSelect.options.length > 0) {
            updateJumlahOptions();
        }
    });
</script>
@endsection
