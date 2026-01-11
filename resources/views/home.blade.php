@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1> Halaman Utama</h1>
            <hr>
                <a href="{{ route('companies.create') }}" type="button" class="btn btn-primary mb-3">Tambah Data</a>
            <hr>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Daftar Company
                <div class="d-flex gap-2">
                
                <form class="input-group"style="width: 350px">
                {{-- <input type="text" class="form-control" name="keyword" placeholder="Cari data produk">
                <button class="btn btn-success" type="submit" id="button-addon2">Cari</button>   --}}
                </form>
                </div>
            </div>
            <div class="card-body">
        
            <table class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Logo</th>
                    <th scope="col">Website</th>
                    <th scope="col">Aksi</th>
                </tr>
                
                </thead>
                <tbody>
                @foreach ($companies as $item)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->email }}</td>
                     <td>
                        <img src="{{ asset('logos/' . $item->logo) }}" alt="Logo" width="100">
                     </td>
                    <td>{{ $item->website}}</td>
                    <td>
                    <!-- Tombol Hapus -->
                        <form action="{{ route('companies.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
              
                    <a href="/companies/{{ $item->id }}/edit" class="btn btn-warning">Edit</a>
                    </td>
                    
                
                </tr> 
                @endforeach



                </tbody>
            </table>
            <hr>
                    </div>
        </div>
    </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <hr>
                <a href="{{ route('employees.create') }}" type="button" class="btn btn-primary mb-3">Tambah Data</a>
            <hr>
            <form action="{{ route('employees.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="file" required>
                <button type="submit" class="btn btn-success">Import Excel</button>
            </form>
            <hr>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                Daftar Employee

            </div>
            <div class="card-body">
        
            <table class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Company</th>
                    <th scope="col">Email</th>
                    <th scope="col">Aksi</th>
                </tr>
                
                </thead>
                <tbody>
           
                @foreach($companies as $company)
                    <tr>
                        <td colspan="5">
                            <strong>{{ $company->nama }}</strong>

                            <a href="{{ route('employees.export.pdf', $company->id) }}"
                            class="btn btn-success btn-sm float-end">
                                Export PDF
                            </a>
                        </td>
                    </tr>

                    @foreach($company->employees as $employee)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $employee->nama_employee }}</td>
                            <td>{{ $company->nama }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                                <a href="/employees/{{ $employee->id }}/edit" class="btn btn-warning">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                @endforeach




                </tbody>
            </table>
            <hr>
                    </div>
        </div>
    </div>
    </div>
</div>
@endsection
