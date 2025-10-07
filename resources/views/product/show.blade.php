@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col">
            <div class="card">
                <div class="card-header">Detail Produk</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                         <th>Nama Produk</th>
                         <td>"{{ $product->nama_produk }}"</td>
                        </tr>
                       <tr>
                       <th>Merek</th>
                       <td>{{ $product->merk }}</td>
                        </tr>
                    <tr>
                       <th>Stok</th>
                       <td>{{ $product->stok }}</td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td>Rp.{{number_format($product->harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Produksi</th>
                        <td>{{date('D M Y', strtotime($product->tanggal_produksi)); }}</td>
                    </tr>
                    <tr>
                        <th>Foto</th>
                        <td>
                            @if ($product->foto)
                            <img src="{{  Storage::url('product/' . $product->foto) }}" alt="Foto Produk"
                            class="img-thumbnail" width="150">
                            @else
                            <p>Tidak Ada Foto</p>
                            @endif
                        </td>
                    </tr>
                </table>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection