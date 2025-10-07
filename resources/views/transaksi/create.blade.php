@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Tambah Data Pembeli</div>

                <div class="card-body">

                    <form action="{{ route('transaksi.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="">Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="tgl_transaksi" required>
                        </div>
                        <div class="form-group">
                            <label for="">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" required>
                        </div>
                        <div class="form-group">
                        <label for="">Id Obat</label>
                            <select class="form-control" name="id_obat">
                            @foreach($obat as $data)
                            <option value="{{ $data->id }}">{{ $data->nama_obat }}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                        <label for="">Id Pembeli</label>
                            <select class="form-control" name="id_pembeli">
                            @foreach($pembeli as $data)
                            <option value="{{ $data->id }}">{{ $data->nama_pembeli }}</option>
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
