@extends('layouts.app')

@section('content')

    <div class="card">
    <div class="card-header">
        Update Data Employee
    </div>
    <div class="card-body">
        <form action="/employees/{{$employee->id}}" method="POST">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Nama Employee</label>
                <input type="text" class="form-control" name="nama_employee" value="{{ old('nama_employee', $employee->nama_employee) }}">
                
                @error('nama_employee')
                    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>
            </div>
           <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Company</label>
                <select name="company_id" class="form-control" required>
                    <option value="">Pilih</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ $employee->company_id == $company->id ? 'selected' : '' }}>
                            {{ $company->nama }}
                        </option>
                    @endforeach
                </select>
                    @error('kategori')
                    <div id="emailHelp" class="form-text text-danger">{{ $message }}</div>
                @enderror
                
            </div>
            </div>
            <div class="col-sm-6">
            <div class="mb-3">
                <label  class="form-label">Email</label>
                <input type="text" class="form-control" name="email" value="{{ old('email', $employee->email) }}">
                
                @error('email')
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