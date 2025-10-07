@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Daftar Barang
                    <a href="{{route('product.create')}}" class="btn btn-sm btn-primary" style="float: right">Tambah</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive">
                            <thead>
                                <th scape="col">No</th>
                                <th scape="col">Nama Produk</th>
                                <th scape="col">Merek</th>
                                <th scape="col">Stok</th>
                                <th scape="col">Harga</th>
                                <th scape="col">Tanggal Produksi</th>
                                <th scape="col">Foto</th>
                                <th scape="col">Aksi</th>
                            </thead>
                            <tbody>
                                @foreach ($product as $data)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $data->nama_produk }}</td>
                                    <td>{{ $data->merk }}</td>
                                    <td>{{ $data->stok }}</td>
                                    <td>Rp.{{number_format($data->harga,0,'.','.')}}</td>
                                    <td>{{ $data->tanggal_produksi }}</td>
                                    <td>
                                        <img src="{{asset('storage/product/'.$data->foto)}}" alt=""
                                        style="width: 50px; height:50px"></td>
                                    <td>
                                        <form action="{{route('product.destroy', $data->id)}}" method="post">
                                            @method('delete')
                                            @csrf
                                            <a href="{{route('product.edit', $data->id)}}" class="btn btn-sm btn-success">Edit</a> |
                                            <a href="{{route('product.show', $data->id)}}" class="btn btn-sm btn-warning">Show</a> |
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda Yakin?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection