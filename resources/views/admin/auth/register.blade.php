@extends('layouts.app')

@section('body')
    <main class="auth-shell">
        <div class="card form-card">
            <h2>Admin Register</h2>
            <form method="POST" action="{{ route('admin.register.store') }}">
                @csrf
                <label>Name <input type="text" name="name" required></label>
                <label>Email <input type="email" name="email" required></label>
                <label>Password <input type="password" name="password" required></label>
                <label>Confirm Password <input type="password" name="password_confirmation" required></label>
                <button type="submit">Create Admin</button>
            </form>
        </div>
    </main>
@endsection
