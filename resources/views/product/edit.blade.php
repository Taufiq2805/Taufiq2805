@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col">
            <div class="card">
                <div class="card-header">Edit Produk</div>
                <div class="card-body">
                <form action="{{route('product.update',$product->id)}}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div class="mb-3">
                        <label for="">Nama Produk</label>
                        <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" name="nama_produk"
                        value="{{$product->nama_produk}}">
                        @error('nama_produk')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="">Merk</label>
                        <input type="text" class="form-control @error('merk') is-invalid @enderror" name="merk"
                        value="{{$product->merk}}">
                        @error('merk')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="">Stok</label>
                        <input type="text" class="form-control @error('stok') is-invalid @enderror" name="stok"
                        value="{{$product->stok}}">
                        @error('stok')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="">Harga</label>
                        <input type="text" class="form-control @error('harga') is-invalid @enderror" name="harga"
                        value="{{$product->harga}}">
                        @error('harga')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="">Tanggal Produksi</label>
                        <input type="date" class="form-control @error('tanggal_produksi') is-invalid @enderror" name="tanggal_produksi"
                          value="{{$product->tanggal_produksi}}">
                        @error('tanggal_produksi')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="">Foto</label>
                        @if ($product->foto)
                        <div class="mb-2">
                            <img src="{{ Storage::url('product/' . $product->foto) }}" alt="Foto Produk"
                                class="img-thumbnail" width="150">
                        </div>
                        @endif
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto"
                           value="{{$product->foto}}">
                        @error('foto')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection