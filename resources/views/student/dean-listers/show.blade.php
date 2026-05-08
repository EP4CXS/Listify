@extends('layouts.student')

@section('content')
    <article class="card">
        <img class="poster" src="{{ $deanLister->image_path ? asset('storage/'.$deanLister->image_path) : asset('images/placeholders/dean-lister.svg') }}" alt="">
        <h2>{{ $deanLister->student_name }}</h2>
        <p>{{ $deanLister->department->name }} · {{ $deanLister->course }}</p>
        <p>{{ $deanLister->semester }} · {{ $deanLister->school_year }}</p>
        <p>Student Number: {{ $deanLister->student_number }}</p>
    </article>
@endsection
