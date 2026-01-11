<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EmployeesImport implements ToModel, WithChunkReading, WithHeadingRow
{
    public function model(array $row)
    {
        return new Employee([
            'nama_employee' => $row['nama_employee'],
            'email'         => $row['email'],
            'company_id'    => $row['company_id'],
        ]);
    }

    public function chunkSize(): int
    {
        return 10;
    }
}
