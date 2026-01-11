@extends('layouts.app')

@section('content')

    <div class="card">
    <div class="card-header">
        Update Data Company
    </div>
    <div class="card-body">
    <form action="{{ route('companies.update', $company->id) }}"method="POST"
      enctype="multipart/form-data">
        @csrf          
        @method('PUT')
 
        <div class="row">
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Nama Company</label>
                <input type="text" class="form-control" name="nama" value="{{ old('nama', $company->nama) }}">
                
                @error('nama')
                    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>
            </div>
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email', $company->email) }}">
                
                @error('email')
                    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>
            </div>
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Logo</label>
                <input type="file" class="form-control" name="logo" value="{{ old('logo', $company->logo) }}">
                
                @error('logo')
                    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>
            </div>
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Website</label>
                <input type="text" class="form-control" name="website" value="{{ old('website', $company->website) }}">
                
                @error('website')
                    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>
            </div>
            <br>

        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary">Update Data</button>
        </div>
        </div>
    </form>
    </div>
    </div>
@endsection