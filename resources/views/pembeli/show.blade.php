@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Show Data Pembeli</div>

                <div class="card-body">

                    
                        <div class="form-group">
                            <label for="">nama Pembeli</label>
                            <input type="text" class="form-control" name="nama_pembeli" value="{{ $pembeli->nama_pembeli }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Jenis Kelamin</label>
                            <input type="text" class="form-control" name="jenis_kelamin" value="{{ $pembeli->jenis_kelamin }}" disabled>
                        </div>
                        <div class="form-group">
                            <label for="">Tanggal Kadaluarsa</label>
                            <input type="date" class="form-control" name="telepon" value="{{ $pembeli->telepon }}" disabled>
                        </div>
                        <a href="{{ route('pembeli.index') }}" class="btn btn-primary">Kembali</a>
                    

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
