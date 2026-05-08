@extends('layouts.admin')

@section('content')
    <div class="card form-card">
        <h2>Create Department</h2>
        @include('admin.departments.partials.form', ['action' => route('admin.departments.store'), 'method' => 'POST', 'department' => null])
    </div>
@endsection
