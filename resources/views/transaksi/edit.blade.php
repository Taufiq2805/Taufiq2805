@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data Produk</div>

                <div class="card-body">

                    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="">Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="tgl_transaksi" value="{{ $transaksi->tgl_transaksi }}" required>
                        </div>
                        <div class="form-group">
                            <label for="">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" value="{{ $transaksi->jumlah }}" required>
                        </div>
                        <div class="form-group">
                            <label for="">Id Obat</label>
                            <select class="form-control" name="id_obat">
                            @foreach($obat as $data)
                            <option value="{{ $data->id }}" {{ $data->id == $transaksi->id_obat ? 'selected' : ''}}>{{ $data->nama_obat }}</option>
                            @endforeach   
                           </select>                         
                        </div>
                        <div class="form-group">
                            <label for="">Id Pembeli</label>
                            <select class="form-control" name="id_pembeli">
                            @foreach($pembeli as $data)
                            <option value="{{ $data->id }}" {{ $data->id == $transaksi->id_kategori ? 'selected' : ''}}>{{ $data->nama_pembeli }}</option>
                            @endforeach   
                           </select>                         
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
