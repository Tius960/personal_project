<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Siswa;
use App\Traits\IdGenerator;

class AdminController extends Controller
{
    use IdGenerator;

    private function generateAnggotaId(){
        return $this->generateSequentialId('ANG', Anggota::class, 'id_anggota', 3);
    }

    private function requireAdmin(){
        if(!in_array(session('role'), ['admin','kepala_sekolah'])){
            return redirect('/login');
        }
        return null;
    }

    public function index(){
        if($redirect = $this->requireAdmin()) return $redirect;
        return view('perpus.admin.index');
    }

    public function anggotaIndex(){
        if($redirect = $this->requireAdmin()) return $redirect;
        $anggota = Anggota::with('siswa')->get();
        return view('perpus.admin.anggota.index', compact('anggota'));
    }

    public function anggotaCreate(){
        if($redirect = $this->requireAdmin()) return $redirect;
        return view('perpus.admin.anggota.create');
    }

    private function generateSiswaId(){
        return $this->generateSequentialId('SIS', Siswa::class, 'id_siswa', 3);
    }

    public function anggotaStore(Request $r){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'username_siswa'=>'required|string|max:10|unique:siswa,username_siswa',
            'password_siswa'=>'required|string|size:8',
            'nama_siswa'=>'required|string|max:50',
            'no_telp'=>'required|string|max:12',
            'alamat'=>'required|string|max:50',
            'kelas'=>'required|string|max:4',
        ]);

        $siswa = Siswa::create([
            'id_siswa' => $this->generateSiswaId(),
            'username_siswa' => $r->username_siswa,
            'password_siswa' => $r->password_siswa,
            'nama_siswa' => $r->nama_siswa,
            'no_telp' => $r->no_telp,
            'alamat' => $r->alamat,
            'kelas' => $r->kelas,
        ]);

        Anggota::create([
            'id_anggota' => $this->generateAnggotaId(),
            'id_siswa' => $siswa->id_siswa,
            'username_anggota' => $siswa->username_siswa,
            'tgl_daftar' => date('Y-m-d'),
        ]);

        return redirect('/admin/anggota')->with('success','Anggota ditambahkan.');
    }

    public function cetakKartuAnggota($id_anggota = null){
        if($redirect = $this->requireAdmin()) return $redirect;
        
        if($id_anggota){
            $anggota = Anggota::with('siswa')->find($id_anggota);
            if(!$anggota){
                return redirect('/admin/anggota')->with('error','Anggota tidak ditemukan.');
            }
            return view('perpus.admin.anggota.cetak-kartu', compact('anggota'));
        } else {
            $anggota = Anggota::with('siswa')->get();
            return view('perpus.admin.anggota.cetak-semua-kartu', compact('anggota'));
        }
    }

    public function anggotaEdit($id_anggota){
        if($redirect = $this->requireAdmin()) return $redirect;
        $anggota = Anggota::with('siswa')->find($id_anggota);
        if(!$anggota){
            return redirect('/admin/anggota')->with('error','Anggota tidak ditemukan.');
        }
        return view('perpus.admin.anggota.edit', compact('anggota'));
    }

    public function anggotaUpdate(Request $r, $id_anggota){
        if($redirect = $this->requireAdmin()) return $redirect;
        
        $anggota = Anggota::findOrFail($id_anggota);
        $siswa = $anggota->siswa;
        $r->validate([
            'username_siswa'=>'required|string|max:10|unique:siswa,username_siswa,'.$siswa->id_siswa.',id_siswa',
            'nama_siswa'=>'required|string|max:50',
            'no_telp'=>'required|string|max:12',
            'alamat'=>'required|string|max:50',
            'kelas'=>'required|string|max:4',
        ]);

        // update siswa record
        $siswa->update($r->only(['username_siswa','nama_siswa','no_telp','alamat','kelas']));

        // keep anggota.username_anggota in sync with siswa.username_siswa
        $anggota->update(['username_anggota' => $r->username_siswa]);
        return redirect('/admin/anggota')->with('success','Anggota diperbarui.');
    }

    public function anggotaDestroy($id_anggota){
        if($redirect = $this->requireAdmin()) return $redirect;
        
        $anggota = Anggota::findOrFail($id_anggota);
        $id_siswa = $anggota->id_siswa;
        
        $anggota->delete();
        Siswa::where('id_siswa', $id_siswa)->delete();
        
        return redirect('/admin/anggota')->with('success','Anggota dihapus.');
    }
}
