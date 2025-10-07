@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Show Data Obat</div>

                <div class="card-body">

                    
                        <div class="form-group">
                            <label for="">nama Obat</label>
                            <input type="text" class="form-control" name="nama_obat" value="{{ $obat->nama_obat }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Jenis Obat</label>
                            <input type="text" class="form-control" name="jenis_obat" value="{{ $obat->jenis_obat }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Tanggal Kadaluarsa</label>
                            <input type="date" class="form-control" name="tgl_kadaluarsa" value="{{ $obat->tgl_kadaluarsa }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Harga</label>
                            <input type="number" class="form-control" name="harga" value="{{ $obat->harga }}" disabled>
                        </div>
                        <a href="{{ route('obat.index') }}" class="btn btn-primary">Kembali</a>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
