<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Employee;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use App\Imports\EmployeesImport;
use Maatwebsite\Excel\Facades\Excel;


class EmployeeController extends Controller
{
    public function create (){
    $companies = Company::all();
    return view('employees.tambahData',compact('companies'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_employee' => 'required|string|max:255',
            'company_id'    => 'required|exists:companies,id',
            'email'         => 'required|email|max:255',
        ], [
            'nama_employee.required' => 'Nama Employee wajib diisi',
            'company_id.required'    => 'Company wajib dipilih',
            'company_id.exists'      => 'Company tidak valid',
            'email.required'         => 'Email wajib diisi',
        ]);

        Employee::create($data);

        return redirect()->route('home')
            ->with('success', 'Employee berhasil dibuat!');
    }


    public function edit($id){
    $employee  = Employee::findOrFail($id);
    $companies = Company::all(); // ← WAJIB all()

    return view('employees.edit', compact('employee', 'companies'));
    }
    public function update($id,Request $request){

    Employee::where('id',$id)->update([
        'nama_employee'=>$request->nama_employee,
        'company_id'=>$request->company_id,
        'email'=>$request->email,
    ]);
    return redirect('/home')->with('pesan_update','berhasil update data');
    }

    public function destroy($id)
    {
        $employees = Employee::findOrFail($id);

        $employees->delete();

        return redirect('/home')->with('success', 'Company berhasil dihapus.');
    }
    

    public function exportPdf(Company $company)
    {
        $employees = $company->employees;

        $pdf = PDF::loadView(
            'employees.pdf',
            compact('company', 'employees')
        );

        return $pdf->download(
            'employees-'.$company->nama.'.pdf'
        );
    }

    public function import(Request $request)
    {
        Excel::import(new EmployeesImport, $request->file('file'));
        return back()->with('success', 'Import berhasil');
    }
}
