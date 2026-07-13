<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPinjam;
use App\Models\Anggota;
use App\Models\Buku;
use App\Traits\IdGenerator;

class PeminjamanController extends Controller
{
    use IdGenerator;

    private function generatePeminjamanId(){
        return $this->generateSequentialId('PIJ', Peminjaman::class, 'id_pinjam', 3);
    }

    private function requireAdmin(){
        if(!in_array(session('role'), ['admin','kepala_sekolah'])){
            return redirect('/login');
        }
        return null;
    }

    public function index(){
        $pinjam = Peminjaman::with('anggota.siswa','buku','detail')->get();
        return view('perpus.peminjaman.index', compact('pinjam'));
    }

    public function create(){
        if($redirect = $this->requireAdmin()) return $redirect;
        $anggota = Anggota::all();
        $buku = Buku::where('jumlah_buku', '>', 0)->get();
        return view('perpus.peminjaman.create', compact('anggota','buku'));
    }

    public function store(Request $r){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'id_anggota'=>'required|string|max:6',
            'id_buku'=>'required|string|max:6',
            'jumlah_pinjam'=>'required|integer|min:1',
            'tgl_pinjam'=>'required|date',
            'keterangan'=>'nullable|string|max:50',
        ]);

        $buku = Buku::findOrFail($r->id_buku);
        if($r->jumlah_pinjam > $buku->jumlah_buku){
            return back()->withInput()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam tidak boleh melebihi stok buku.']);
        }

        $tglPinjam = $r->tgl_pinjam;
        $data = [
            'id_pinjam' => $this->generatePeminjamanId(),
            'id_anggota' => $r->id_anggota,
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

        return redirect('/peminjaman')->with('success','Peminjaman tercatat.');
    }

    public function edit($id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $pinjam = Peminjaman::findOrFail($id);
        $anggota = Anggota::all();
        $buku = Buku::all();
        $detail = DetailPinjam::where('id_pinjam', $id)->first();
        return view('perpus.peminjaman.edit', compact('pinjam','anggota','buku','detail'));
    }

    public function update(Request $r, $id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'id_anggota'=>'required|string|max:6',
            'id_buku'=>'required|string|max:6',
            'jumlah_pinjam'=>'required|integer|min:1',
            'tgl_pinjam'=>'required|date',
            'keterangan'=>'nullable|string|max:50',
        ]);

        $pinjam = Peminjaman::findOrFail($id);
        $detail = DetailPinjam::where('id_pinjam', $id)->first();
        $oldJumlah = $detail->jumlah_pinjam ?? 1;
        $oldBukuId = $detail->id_buku ?? $pinjam->id_buku;

        $newBuku = Buku::findOrFail($r->id_buku);
        if ($oldBukuId === $newBuku->id_buku) {
            $stockNeeded = $r->jumlah_pinjam - $oldJumlah;
            if ($stockNeeded > 0 && $stockNeeded > $newBuku->jumlah_buku) {
                return back()->withInput()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam tidak boleh melebihi stok buku.']);
            }
            if ($stockNeeded > 0) {
                $newBuku->decrement('jumlah_buku', $stockNeeded);
            } elseif ($stockNeeded < 0) {
                $newBuku->increment('jumlah_buku', abs($stockNeeded));
            }
        } else {
            $oldBuku = Buku::find($oldBukuId);
            if ($oldBuku) {
                $oldBuku->increment('jumlah_buku', $oldJumlah);
            }
            if ($r->jumlah_pinjam > $newBuku->jumlah_buku) {
                return back()->withInput()->withErrors(['jumlah_pinjam' => 'Jumlah pinjam tidak boleh melebihi stok buku.']);
            }
            $newBuku->decrement('jumlah_buku', $r->jumlah_pinjam);
        }

        $tglPinjam = $r->tgl_pinjam;
        $pinjam->update([
            'id_anggota' => $r->id_anggota,
            'id_buku' => $r->id_buku,
            'tgl_pinjam' => $tglPinjam,
            'tgl_pengembalian' => date('Y-m-d', strtotime('+7 days', strtotime($tglPinjam))),
        ]);

        if($detail){
            $detail->update([
                'id_buku' => $r->id_buku,
                'jumlah_pinjam' => $r->jumlah_pinjam,
                'keterangan' => $r->keterangan ?? '',
            ]);
        }

        return redirect('/peminjaman')->with('success','Peminjaman diperbarui.');
    }

    public function destroy($id){
        if($redirect = $this->requireAdmin()) return $redirect;
        Peminjaman::findOrFail($id)->delete();
        DetailPinjam::where('id_pinjam', $id)->delete();
        return redirect('/peminjaman')->with('success','Peminjaman dihapus.');
    }
}
