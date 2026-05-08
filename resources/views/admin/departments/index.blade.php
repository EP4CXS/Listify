@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="actions">
            <h2>Departments</h2>
            <a class="btn" href="{{ route('admin.departments.create') }}">Add Department</a>
        </div>
        <table>
            <thead><tr><th>Name</th><th>Code</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach ($departments as $department)
                    <tr>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->code }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.departments.edit', $department) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.departments.destroy', $department) }}">@csrf @method('DELETE')<button>Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
