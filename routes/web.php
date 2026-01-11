<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;


use App\Http\Controllers\HomeController;      // <- harus ada

Route::get('/', function () {
    return redirect('/login');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {
        abort_if(auth()->user()->role !== 'admin', 403);
        return 'Dashboard Admin';
    });
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create'); 
Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
Route::get('/companies/{id}/edit',[CompanyController::class,'edit']);
Route::put('/companies/{id}',[CompanyController::class,'update']);
Route::resource('companies', CompanyController::class);

Route::resource('employees', EmployeeController::class);

// export PDF (TIDAK BENTROK)
Route::get(
    '/companies/{company}/employees/pdf',
    [EmployeeController::class, 'exportPdf']
)->name('employees.export.pdf');

Route::post('/employees/import', [EmployeeController::class, 'import'])
    ->name('employees.import');

