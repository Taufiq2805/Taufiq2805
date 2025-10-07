@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Show Data Telepon</div>

                <div class="card-body">

                    
                        <div class="form-group">
                            <label for="">Nomor</label>
                            <input type="text" class="form-control" name="nomor" value="{{ $telepon->nomor }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Nama</label>
                            <input type="text" class="form-control" name="nama" value="{{ $telepon->pengguna->nama }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">ID Pengguna</label>
                            <input type="text" class="form-control" name="id_pengguna" value="{{ $telepon->id_pengguna }}" disabled>
                        </div>
                        <a href="{{ route('telepon.index') }}" class="btn btn-primary">Kembali</a>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
