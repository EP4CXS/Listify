@extends('layouts.student')

@section('content')
    <div class="card">
        <h2>Published Dean Listers</h2>
        <form class="filters" method="GET">
            <input name="search" placeholder="Search name or student number" value="{{ request('search') }}">
            <select name="department_id">
                <option value="">All Departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department_id') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
            <button type="submit">Filter</button>
        </form>
        <table>
            <thead><tr><th>Image</th><th>Name</th><th>Department</th><th>Semester</th><th>School Year</th></tr></thead>
            <tbody>
                @forelse ($deanListers as $entry)
                    <tr>
                        <td><img class="thumb" src="{{ $entry->image_path ? asset('storage/'.$entry->image_path) : asset('images/placeholders/dean-lister.svg') }}" alt=""></td>
                        <td><a href="{{ route('student.dean-listers.show', $entry) }}">{{ $entry->student_name }}</a></td>
                        <td>{{ $entry->department->code }}</td>
                        <td>{{ $entry->semester }}</td>
                        <td>{{ $entry->school_year }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No published dean listers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $deanListers->links() }}
    </div>
@endsection
