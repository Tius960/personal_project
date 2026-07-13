<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use App\Models\Anggota;
use App\Traits\IdGenerator;

class KunjunganController extends Controller
{
    use IdGenerator;

    private function generateKunjunganId(){
        return $this->generateSequentialId('KUN', Kunjungan::class, 'id_kunjungan', 3);
    }

    private function requireAdmin(){
        if(!in_array(session('role'), ['admin','kepala_sekolah'])){
            return redirect('/login');
        }
        return null;
    }

    public function index(){
        $kunj = Kunjungan::with('anggota.siswa')->get();
        return view('perpus.kunjungan.index', compact('kunj'));
    }

    public function create(){
        if($redirect = $this->requireAdmin()) return $redirect;
        $anggota = Anggota::all();
        return view('perpus.kunjungan.create', compact('anggota'));
    }

    public function store(Request $r){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'id_anggota'=>'required|string|max:6',
            'tgl_kunjungan'=>'nullable|date',
        ]);
        $data = $r->only(['id_anggota','tgl_kunjungan']);
        $data['id_kunjungan'] = $this->generateKunjunganId();
        Kunjungan::create($data);
        return redirect('/kunjungan')->with('success','Kunjungan dicatat.');
    }

    public function edit($id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $kunjungan = Kunjungan::findOrFail($id);
        $anggota = Anggota::all();
        return view('perpus.kunjungan.edit', compact('kunjungan','anggota'));
    }

    public function update(Request $r, $id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'id_anggota'=>'required|string|max:6',
            'tgl_kunjungan'=>'nullable|date',
        ]);
        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->update($r->only(['id_anggota','tgl_kunjungan']));
        return redirect('/kunjungan')->with('success','Kunjungan diperbarui.');
    }

    public function destroy($id){
        if($redirect = $this->requireAdmin()) return $redirect;
        Kunjungan::findOrFail($id)->delete();
        return redirect('/kunjungan')->with('success','Kunjungan dihapus.');
    }
}
