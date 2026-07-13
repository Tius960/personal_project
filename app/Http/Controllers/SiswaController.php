<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\DetailPinjam;
use App\Models\Anggota;
use App\Models\Kunjungan;
use App\Traits\IdGenerator;

class SiswaController extends Controller
{
    use IdGenerator;

    private function generatePeminjamanId(){
        return $this->generateSequentialId('PIJ', Peminjaman::class, 'id_pinjam', 3);
    }

    private function generateKunjunganId(){
        return $this->generateSequentialId('KUN', Kunjungan::class, 'id_kunjungan', 3);
    }

    private function requireSiswa(){
        if(session('role') !== 'anggota'){
            return redirect('/login');
        }
        return null;
    }

    public function index(){
        if($redirect = $this->requireSiswa()) return $redirect;
        return view('perpus.siswa.index');
    }

    public function bukuIndex(){
        if($redirect = $this->requireSiswa()) return $redirect;
        $buku = Buku::all();
        return view('perpus.siswa.buku', compact('buku'));
    }

    public function createPeminjaman(){
        if($redirect = $this->requireSiswa()) return $redirect;
        $buku = Buku::where('jumlah_buku', '>', 0)->get();
        return view('perpus.siswa.peminjaman_create', compact('buku'));
    }

    public function createKunjungan(){
        if($redirect = $this->requireSiswa()) return $redirect;
        return view('perpus.siswa.kunjungan_create');
    }

    public function riwayat(Request $r){
        if($redirect = $this->requireSiswa()) return $redirect;
        $id = $r->query('id_anggota', session('id_anggota'));
        $pinjam = $id ? Peminjaman::where('id_anggota',$id)->get() : collect([]);
        $buku = Buku::pluck('judul_buku','id_buku');
        $detailKeterangan = $pinjam->isNotEmpty()
            ? DetailPinjam::whereIn('id_pinjam', $pinjam->pluck('id_pinjam'))->pluck('keterangan','id_pinjam')
            : collect([]);
        return view('perpus.siswa.riwayat', compact('pinjam','buku','detailKeterangan'));
    }

    public function pinjam(Request $r){
        if($redirect = $this->requireSiswa()) return $redirect;
        $r->validate([
            'id_buku' => 'required|string|max:6',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date',
            'keterangan' => 'nullable|string|max:250',
        ]);

        $idAnggota = session('id_anggota');
        if(!$idAnggota){
            return redirect('/siswa')->withErrors(['id_anggota'=>'Akun anggota tidak ditemukan. Silakan login ulang.']);
        }

        $buku = Buku::findOrFail($r->id_buku);
        if($r->jumlah_pinjam > $buku->jumlah_buku){
            return back()->withInput()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam tidak boleh melebihi stok buku.']);
        }

        $tglPinjam = $r->tgl_pinjam;
        $data = [
            'id_pinjam' => $this->generatePeminjamanId(),
            'id_anggota' => $idAnggota,
            'id_buku' => $r->id_buku,
            'tgl_pinjam' => $tglPinjam,
            'tgl_pengembalian' => date('Y-m-d', strtotime('+7 days', strtotime($tglPinjam))),
        ];

        Peminjaman::create($data);
        DetailPinjam::create([
            'id_pinjam' => $data['id_pinjam'],
            'id_buku' => $data['id_buku'],
            'jumlah_pinjam' => $r->jumlah_pinjam,
            'keterangan' => $r->keterangan ?? '',
        ]);

        $buku->decrement('jumlah_buku', $r->jumlah_pinjam);

        return redirect('/siswa/peminjaman')->with('success','Peminjaman tersimpan.');
    }

    public function storeKunjungan(Request $r){
        if($redirect = $this->requireSiswa()) return $redirect;
        $r->validate([
            'username_siswa'=>'required|string|max:10',
            'password_siswa'=>'required|string|size:8',
        ]);

        $siswa = Siswa::where('username_siswa', $r->username_siswa)
            ->where('password_siswa', $r->password_siswa)
            ->first();

        if(!$siswa){
            return back()->withInput()->withErrors(['username_siswa' => 'Username atau password tidak sesuai.']);
        }

        if($siswa->id_siswa !== session('id_siswa')){
            return back()->withInput()->withErrors(['username_siswa' => 'Username tidak cocok dengan akun yang sedang login.']);
        }

        $anggota = Anggota::where('id_siswa', $siswa->id_siswa)->first();
        if(!$anggota){
            return back()->withInput()->withErrors(['username_siswa' => 'Akun anggota belum terdaftar.']);
        }

        $today = date('Y-m-d');
        $exists = Kunjungan::where('id_anggota', $anggota->id_anggota)
            ->whereDate('tgl_kunjungan', $today)
            ->exists();

        if($exists){
            return back()->withInput()->withErrors(['username_siswa' => 'Username siswa ini sudah mengisi kunjungan hari ini.']);
        }

        Kunjungan::create([
            'id_kunjungan' => $this->generateKunjunganId(),
            'id_anggota' => $anggota->id_anggota,
            'tgl_kunjungan' => $today,
        ]);
        return redirect('/siswa')->with('success','Kunjungan dicatat.');
    }
}
