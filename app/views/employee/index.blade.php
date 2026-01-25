@extends('layout')

@section('title', 'Employee List')

@section('content')

<style>
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: left;
    }

    th {
        background: #f5f5f5;
    }

    a {
        margin-right: 8px;
    }
</style>

<a href="index.php?action=create">Add New Employee</a>

<br><br>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Job Title</th>
            <th>Skills</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($employees as $employee)
            <tr>
                <td>{{ $employee['name'] }}</td>
                <td>{{ $employee['title'] }}</td>
                <td>{{ $employee['skills'] }}</td>
                <td>
                    <a href="index.php?action=edit&id={{ $employee['id'] }}">Edit</a>
                    <a href="index.php?action=delete&id={{ $employee['id'] }}"
                       onclick="return confirm('Delete this employee?');">
                        Delete
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align:center;">No employees found</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
