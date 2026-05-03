<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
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


    public function hapus()
    {
       
    }
    public function edit(Produk $produk)
{
     
}

public function editproduk(Request $request, Produk $produk)
{
    
}
   public function tampiltambahproduk(kategori $kategori)
    {
        
    }

    public function tambahproduk(Request $request)
    {
        
    }
}
