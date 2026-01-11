<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employees PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        th {
            background: #f0f0f0;
        }
    </style>
</head>
<body>

<h2>Data Employees</h2>
<p><strong>Company:</strong> {{ $company->nama }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Employee</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $index => $employee)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $employee->nama_employee }}</td>
            <td>{{ $employee->email }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
