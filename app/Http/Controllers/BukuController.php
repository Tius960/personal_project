<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Traits\IdGenerator;

class BukuController extends Controller
{
    use IdGenerator;

    private function generateBukuId(){
        return $this->generateSequentialId('BUK', Buku::class, 'id_buku', 3);
    }

    private function requireAdmin(){
        if(!in_array(session('role'), ['admin','kepala_sekolah'])){
            return redirect('/login');
        }
        return null;
    }

    public function index(){
        $buku = Buku::all();
        return view('perpus.buku.index', compact('buku'));
    }

    public function create(){
        if($redirect = $this->requireAdmin()) return $redirect;
        return view('perpus.buku.create');
    }

    public function store(Request $r){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'judul_buku'=>'required|string|max:50',
            'pengarang_buku'=>'required|string|max:20',
            'penerbit_buku'=>'required|string|max:20',
            'tahun_terbit'=>'required|digits:4|integer',
            'jumlah_buku'=>'required|integer|min:1|max:99',
        ]);
        $data = $r->only(['judul_buku','pengarang_buku','penerbit_buku','tahun_terbit','jumlah_buku']);
        $data['id_buku'] = $this->generateBukuId();
        Buku::create($data);
        return redirect('/buku')->with('success','Buku disimpan.');
    }

    public function edit($id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $b = Buku::findOrFail($id);
        return view('perpus.buku.edit', ['buku'=>$b]);
    }

    public function update(Request $r, $id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $r->validate([
            'judul_buku'=>'required|string|max:50',
            'pengarang_buku'=>'required|string|max:20',
            'penerbit_buku'=>'required|string|max:20',
            'tahun_terbit'=>'required|digits:4|integer',
            'jumlah_buku'=>'required|integer|min:1|max:99',
        ]);
        $b = Buku::findOrFail($id);
        $b->update($r->only(['judul_buku','pengarang_buku','penerbit_buku','tahun_terbit','jumlah_buku']));
        return redirect('/buku')->with('success','Buku diperbarui.');
    }

    public function destroy($id){
        if($redirect = $this->requireAdmin()) return $redirect;
        $b = Buku::findOrFail($id);
        $b->delete();
        return redirect('/buku')->with('success','Buku dihapus.');
    }
}
