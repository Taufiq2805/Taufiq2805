<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produck;
use App\Models\Kategori;

class ProduckController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $produck = Produck::latest()->get();
        return view('produck.index', compact('produck'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('produck.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $produck = new Produck;
        $produck->nama_produk = $request->nama_produk;
        $produck->harga = $request->harga;
        $produck->stok = $request->stok;
        $produck->id_kategori = $request->id_kategori; 
        $produck->save();

        session()->flash('success', 'Data Berhasil Ditambahkan');

        return redirect()->route('produck.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $produck = Produck::findorfail($id);
        return view('produck.show', compact('produck'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $produck = Produck::findOrFail($id);
        $kategori = Kategori::all();
        return view('produck.edit', compact('produck','kategori'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $produck = Produck::findOrFail($id);
        $produck->nama_produk = $request->nama_produk;
        $produck->harga = $request->harga;
        $produck->stok = $request->stok;
        $produck->id_kategori = $request->id_kategori;
        $produck->save();
   
        session()->flash('succes', 'Data Berhasil dirubah');
   
        return redirect()->route('produck.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $produck = Produck::findOrFail($id);
        $produck->delete();
        return redirect()->route('produck.index')->with('success','Data Berhasil Dihapus');
    }
}
