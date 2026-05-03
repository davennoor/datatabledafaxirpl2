<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DafaController extends Controller
{
    public function home()
    {
        $data = Produk::all();
        return view('home',compact('data'));
    }

    public function login()
    {
        return view('login');
    }

    public function postlogin(Request $request)
    {
        $cek=$request->validate([
            'email'=>'required',
            'password'=>'required',
        ]);

        if(Auth::attempt($cek))
        {
            $user=Auth::user();
            
                if($user->role =='admin')
                    {
                    return redirect()->route('home')->with('info','welcomeeee'.$user->name);
                    }
                else
                    {
                    return redirect()->route('summary')->with('info','haiiii'.$user->name);
                    }
            }
            return back()->with('info','Gagallllllllll');
        
    }

    public function produk()
    {
        return view('produk');
    }

    public function keranjang()
    {
        return view('keranjang');
    }

    public function summary()
    {
        return view('summary');
    }


    public function hapus(Produk $produk)
    {
       $produk->delete();
       return redirect()->route('home');
    }
    public function edit(Produk $produk)
{
     $kategori=Kategori::all();
    return view('edit',compact('produk','kategori'));
    
}

public function editproduk(Request $request, Produk $produk)
{
    // 1. Validasi data (mirip seperti tambah produk)//dari gpt
    $request->validate([
        'kategori_id' => 'required',
        'name' => 'required',
        'harga' => 'required|numeric',
        'foto' => 'nullable|file|image' // nullable karena foto tidak wajib diganti
    ]);

    // 2. Siapkan data yang mau diupdate
    $updateData = [
        'kategori_id' => $request->kategori_id,
        'name' => $request->name,
        'harga' => $request->harga,
    ];

    // 3. Cek jika user upload foto baru
    if ($request->hasFile('foto')) {
        $updateData['foto'] = $request->foto->store('images', 'public');
    }

    // 4. Jalankan perintah update ke database
    $produk->update($updateData);//sampesini

    // 5. Baru deh redirect
    return redirect()->route('home');
    
}
   public function tampiltambahproduk(kategori $kategori)
    {
        $kategori=Kategori::all();
        return view('tambah',compact('kategori'));
    }

    public function tambahproduk(Request $request)
    {
        $request->validate([
            'kategori_id'=>'required',
            'name'=>'required',
            'harga'=>'required|numeric',
            'foto'=>'required|file|image'
        ]);
        Produk::create([
            'kategori_id'=>$request->kategori_id,
            'name'=>$request->name,
            'harga'=>$request->harga,
            'foto'=>$request->foto->store('images','public')
        ]);
        return redirect()->route('home');
    }
}
