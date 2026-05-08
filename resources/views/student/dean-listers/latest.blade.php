@extends('layouts.student')

@section('content')
    <div class="card">
        <h2>Latest Dean Lister</h2>
        @if ($latest)
            <h3>{{ $latest->student_name }}</h3>
            <p>{{ $latest->department->name }} · {{ $latest->semester }} · {{ $latest->school_year }}</p>
        @else
            <p>No published dean lister yet.</p>
        @endif
    </div>
@endsection
