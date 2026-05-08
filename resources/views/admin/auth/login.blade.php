@extends('layouts.app')

@section('body')
    <main class="auth-shell">
        <div class="card form-card">
            <h2>Admin Login</h2>
            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <label>Email <input type="email" name="email" required></label>
                <label>Password <input type="password" name="password" required></label>
                <button type="submit">Login</button>
            </form>
        </div>
    </main>
@endsection
