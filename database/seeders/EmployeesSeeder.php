<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Company;

class EmployeesSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            Employee::create([
                'nama' => 'Employee ' . $company->id,
                'company' => $company->id,
                'email' => 'employee'.$company->id.'@example.com',
            ]);
        }
    }
}
