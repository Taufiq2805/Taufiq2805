<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Storage;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $product = Product::latest()->get();
        return view('product.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'nama_produk' => 'required',
        //     'foto' => 'required|mimes:png,jpg|max:1024',
        //     'merk' => 'required',
        //     'harga' => 'required|numeric',
        //     'stok' => 'required|numeric',
        //     'tanggal_produksi' => 'required',
        // ]);
        $product   = new Product(); 
        $product->nama_produk       = $request->nama_produk;
        $product->merk              = $request->merk;
        $product->harga             = $request->harga;
        $product->stok              = $request->stok;
        $product->tanggal_produksi  = $request->tanggal_produksi;

        // $image = $request->file('foto');
        // $image->storeAs('public/product', $image->hashName());
        // $product->foto = $image->hashName();
        if($request->hasFile('foto')){
            $image = $request->file('foto');
            $name = rand(1000,9999) . $image->getClientOriginalName();
            $image->move('storage/product', $name);
            $product->foto = $name;
        }
        $product->save();
        return redirect()->route('product.index')->with('success', 'data berhasil disimpan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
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
        $validated = $request->validate([
            'nama_produk' => 'required',
            'foto' => 'nullable|mimes:png,jpg|max:1024',
            'merk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'tanggal_produksi' => 'required',
        ]);
            $product   = Product::findOrFail($id); 
            $product->nama_produk       = $request->nama_produk;
            $product->merk              = $request->merk;
            $product->harga             = $request->harga;
            $product->stok              = $request->stok;
            $product->tanggal_produksi  = $request->tanggal_produksi;

        // if($request->hasFile('foto')){
        //     //hapus gambar lama jika ada
        //     if($product->foto && Storage::exists('public/product/'. $product->foto)) {
        //         Storage::delete('public/product/'. $product->foto);
        //     }
        
        //     //upload gambar / foto baru
        //    $image = $request->file('foto');
        //    $image->storeAs('public/product', $image->hashName());
        //    $product->foto = $image->hashName();
        // }
        if($request->hasFile('foto')){
            $product->deleteImage(); //tambahkan
            $image = $request->file('foto');
            $name = rand(1000,9999) . $image->getClientOriginalName();
            $image->move('storage/product', $name);
            $product->foto = $name;
        }
           $product->save();
           return redirect()->route('product.index')->with('success', 'data berhasil diedit');
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id); 
        //hapus foto

        if($product->foto && Storage::exists('public/product/'. $product->foto)) {
            Storage::delete('public/product/'. $product->foto);
        }
        $product->delete();
        return redirect()->route('product.index')->with('success', 'data berhasil dihapus');
    }
}
