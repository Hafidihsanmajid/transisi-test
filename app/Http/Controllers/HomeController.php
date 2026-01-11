<?php

namespace App\Http\Controllers;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Ambil semua employees beserta relasi company
        // $employees = Employee::with('company')->get();
        $employees = DB::table('employees')
        ->join('companies', 'employees.company_id', '=', 'companies.id')
        ->select(
            'employees.id',
            'employees.nama_employee as employee_nama',
            'employees.email as employee_email',
            'companies.nama as company_nama'
        )
        ->get();


        $companies = Company::with('employees')->get();
        return view('home', compact('companies'));
        
    }
}
