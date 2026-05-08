@extends('layouts.admin')

@section('content')
    <div class="card form-card">
        <h2>Create Dean Lister</h2>
        @include('admin.dean-listers.partials.form', ['action' => route('admin.dean-listers.store'), 'method' => 'POST', 'deanLister' => null])
    </div>
@endsection
