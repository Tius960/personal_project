<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Anggota;
use App\Models\Admin;
use App\Models\KepalaSekolah;
use App\Traits\IdGenerator;

class AuthController extends Controller
{
    use IdGenerator;

    private function generateSiswaId(){
        return $this->generateSequentialId('SIS', Siswa::class, 'id_siswa', 3);
    }

    private function generateAnggotaId(){
        return $this->generateSequentialId('ANG', Anggota::class, 'id_anggota', 3);
    }

    public function showLogin(){
        if(session('role')){
            return in_array(session('role'), ['admin','kepala_sekolah'])
                ? redirect('/admin')
                : redirect('/siswa');
        }
        return view('perpus.login');
    }

    public function login(Request $r){
        $r->validate([
            'username'=>'required|string|max:10',
            'password'=>'required|string|size:8',
        ]);

        $username = $r->username;
        $password = $r->password;

        $admin = Admin::where('username',$username)
            ->where('password',$password)
            ->first();

        if($admin){
            session(['role'=>'admin','user_name'=>'Admin']);
            return redirect('/admin');
        }

        $kepala = KepalaSekolah::where('username_kepsek',$username)
            ->where('password_kepsek',$password)
            ->first();

        if($kepala){
            session(['role'=>'kepala_sekolah','user_name'=>'Kepala Sekolah']);
            return redirect('/admin');
        }

        $siswa = Siswa::where('username_siswa',$username)
            ->where('password_siswa',$password)
            ->first();

        if($siswa){
            $sessionData = [
                'role' => 'anggota',
                'user_name' => $siswa->nama_siswa,
                'id_siswa' => $siswa->id_siswa,
            ];

            $anggota = Anggota::where('id_siswa', $siswa->id_siswa)->first();
            if($anggota){
                $sessionData['id_anggota'] = $anggota->id_anggota;
            }

            session($sessionData);
            return redirect('/siswa');
        }

        return back()->withErrors(['username'=>'Login gagal. Periksa username dan password.'])->withInput();
    }

    public function logout(){
        session()->flush();
        return redirect('/login')->with('success','Anda berhasil logout.');
    }

    public function showRegister(){
        return view('perpus.register');
    }

    public function register(Request $r){
        $r->validate([
            'username_siswa'=>'required|string|max:10|unique:siswa,username_siswa',
            'password_siswa'=>'required|string|size:8',
            'nama_siswa'=>'required|string|max:50',
            'no_telp'=>'required|string|max:12',
            'alamat'=>'required|string|max:50',
            'kelas'=>'required|string|max:4',
        ]);

        $siswa = Siswa::create([
            'id_siswa'=>$this->generateSiswaId(),
            'username_siswa'=>$r->username_siswa,
            'password_siswa'=>$r->password_siswa,
            'nama_siswa'=>$r->nama_siswa,
            'no_telp'=>$r->no_telp,
            'alamat'=>$r->alamat,
            'kelas'=>$r->kelas,
        ]);

        Anggota::create([
            'id_anggota'=>$this->generateAnggotaId(),
            'id_siswa'=>$siswa->id_siswa,
            'username_anggota'=>$siswa->username_siswa,
            'tgl_daftar'=>date('Y-m-d'),
        ]);

        return redirect('/login')->with('success','Siswa terdaftar. Silakan login.');
    }
}
