@extends('layouts.app')

@section('content')

    <div class="card">
    <div class="card-header">
        Tambah Data
    </div>
    <div class="card-body">
        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Nama Employee</label>
                <input type="text" class="form-control" name="nama_employee" value="{{old('nama_employee') }}">
                 @error('nama_employee')<p style="color:red">{{ $message }}</p>@enderror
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
                <label  class="form-label">Company</label>
                <select class="form-select" name="company_id">
                    <option value="">Pilih</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->nama }}
                        </option>
                    @endforeach
                </select>

                @error('company_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                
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