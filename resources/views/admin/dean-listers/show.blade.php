@extends('layouts.admin')

@section('content')
    <article class="card">
        <h2>{{ $deanLister->student_name }}</h2>
        <p>{{ $deanLister->department->name }} · {{ $deanLister->course }}</p>
        <p>Student Number: {{ $deanLister->student_number }}</p>
        <img class="poster" src="{{ $deanLister->image_path ? asset('storage/'.$deanLister->image_path) : asset('images/placeholders/dean-lister.svg') }}" alt="">
    </article>
@endsection
