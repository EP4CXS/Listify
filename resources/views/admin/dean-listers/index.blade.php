@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="actions">
            <h2>Dean Lister Management</h2>
            <a class="btn" href="{{ route('admin.dean-listers.create') }}">New Dean Lister</a>
        </div>
        <table>
            <thead><tr><th>Image</th><th>Name</th><th>Department</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach ($deanListers as $entry)
                    <tr>
                        <td><img class="thumb" src="{{ $entry->image_path ? asset('storage/'.$entry->image_path) : asset('images/placeholders/dean-lister.svg') }}" alt=""></td>
                        <td>{{ $entry->student_name }}</td>
                        <td>{{ $entry->department->code }}</td>
                        <td><span class="badge">{{ $entry->status }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.dean-listers.edit', $entry) }}">Edit</a>
                            <form action="{{ route('admin.dean-listers.publish', $entry) }}" method="POST">@csrf <button>Publish</button></form>
                            <form action="{{ route('admin.dean-listers.destroy', $entry) }}" method="POST">@csrf @method('DELETE') <button>Delete</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $deanListers->links() }}
    </div>
@endsection
