@extends('layouts.app')

@section('body')
    <main class="auth-shell">
        <div class="card form-card">
            <h2>Create Account</h2>
            <p class="subtitle">Join Listify today</p>
            
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            
            @foreach ($errors->all() as $error)
                <div class="alert error">{{ $error }}</div>
            @endforeach
            
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your name" required>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password (min 8 chars with letters & numbers)" required>
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm your password" required>
                <label>Account Type</label>
                <select name="role" required>
                    <option value="" disabled @selected(! old('role'))>Select account type</option>
                    <option value="student" @selected(old('role') === 'student')>Student</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
                <button type="submit">Create Account</button>
            </form>
            <p class="auth-footer">Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </main>
@endsection