@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Show Data Transaksi</div>

                <div class="card-body">

                    
                        <div class="form-group">
                            <label for="">Tanggal Transaksi</label>
                            <input type="text" class="form-control" name="tgl_transaksi" value="{{ $transaksi->tgl_transaksi }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Jumlah</label>
                            <input type="text" class="form-control" name="jumlah" value="{{ $transaksi->tgl_transaksi }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Id Obat</label>
                            <input type="text" class="form-control" name="id_obat" value="{{ $transaksi->obat->nama_obat }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">ID Pengguna</label>
                            <input type="text" class="form-control" name="id_pengguna" value="{{ $transaksi->pembeli->nama_pembeli }}" disabled>
                        </div>
                        <a href="{{ route('telepon.index') }}" class="btn btn-primary">Kembali</a>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
