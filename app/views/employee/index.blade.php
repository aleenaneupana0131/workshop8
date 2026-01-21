@extends('layout')

@section('title', 'Employee Database')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <p>List of all registered team members.</p>
        <a href="index.php?action=create" class="btn btn-add">+ Add Employee</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Job Title</th>
                <th>Skills</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(count($employees) > 0)
                @foreach ($employees as $e)
                <tr>
                    <td><strong>{{ $e['name'] }}</strong></td>
                    <td>{{ $e['title'] }}</td>
                    <td>
                        @foreach (explode(',', $e['skills']) as $skill)
                            <span class="skill-tag">{{ trim($skill) }}</span>
                        @endforeach
                    </td>
                    <td style="text-align: center;">
                        <div class="action-links">
                            <a href="index.php?action=edit&id={{ $e['id'] }}" class="btn btn-edit">Edit</a>
                            <a href="index.php?action=delete&id={{ $e['id'] }}" 
                               class="btn btn-delete" 
                               onclick="return confirm('Delete this employee?')">Delete</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" style="text-align: center; color: #7f8c8d;">No employees found.</td>
                </tr>
            @endif
        </tbody>
    </table>
@endsection