@extends('layouts.app')

@section('body')
    <main class="auth-shell">
        <div class="card form-card">
            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in to continue to Listify</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
                <button type="submit">Sign In</button>
            </form>
            <p class="auth-footer">No account yet? <a href="{{ route('register') }}">Sign up</a></p>
        </div>
    </main>
@endsection
