@extends('layouts.student')

@section('content')
    <div class="card form-card">
        <h2>Student Register</h2>
        <form method="POST" action="{{ route('student.register.store') }}">
            @csrf
            <label>Name <input type="text" name="name" required></label>
            <label>Email <input type="email" name="email" required></label>
            <label>Password <input type="password" name="password" required></label>
            <label>Confirm Password <input type="password" name="password_confirmation" required></label>
            <button type="submit">Create Account</button>
        </form>
    </div>
@endsection
