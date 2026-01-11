@extends('layouts.app')

@section('content')

    <div class="card">
    <div class="card-header">
        Tambah Data
    </div>
    <div class="card-body">
        <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Nama Company</label>
                <input type="text" class="form-control" name="nama" value="{{old('nama') }}">
                 @error('nama')<p style="color:red">{{ $message }}</p>@enderror
            </div>
            </div>
            
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Email</label>
                <input type="text" class="form-control" name="email" value="{{old('email') }}">
                 @error('email')<p style="color:red">{{ $message }}</p>@enderror
            </div>
            </div>
            <div class="col-sm-6">
                <div class="mb-3">
                    <label class="form-label">Logo</label>
                    <input type="file" class="form-control" name="logo">
                    @error('logo')<p style="color:red">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Website</label>
                <input type="text" class="form-control" name="website" value="{{old('website') }}">
                 @error('website')<p style="color:red">{{ $message }}</p>@enderror
            </div>
            </div>
        <div class="col-sm-12">
            <div class="mb-6"> 
                <button type="submit" class="btn btn-primary">Tambah Data</button>
            </div>
            <br>     
            <div class="mb-6"> 
                <a href="/home" class="btn btn-warning">Kembali</button></a>     
            </div>
        </div>
        </div>
        </form>
    </div>
    </div>
@endsection