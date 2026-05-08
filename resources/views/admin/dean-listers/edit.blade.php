@extends('layouts.admin')

@section('content')
    <div class="card form-card">
        <h2>Edit Dean Lister</h2>
        @include('admin.dean-listers.partials.form', ['action' => route('admin.dean-listers.update', $deanLister), 'method' => 'PUT', 'deanLister' => $deanLister])
    </div>
@endsection
