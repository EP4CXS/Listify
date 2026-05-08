@extends('layouts.admin')

@section('content')
    <div class="card form-card">
        <h2>Edit Department</h2>
        @include('admin.departments.partials.form', ['action' => route('admin.departments.update', $department), 'method' => 'PUT', 'department' => $department])
    </div>
@endsection
