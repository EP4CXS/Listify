@extends('layouts.student')

@section('content')
    <div class="card form-card">
        <h2>Student Login</h2>
        <form method="POST" action="{{ route('student.login.store') }}">
            @csrf
            <label>Email <input type="email" name="email" required></label>
            <label>Password <input type="password" name="password" required></label>
            <button type="submit">Login</button>
        </form>
    </div>
@endsection
