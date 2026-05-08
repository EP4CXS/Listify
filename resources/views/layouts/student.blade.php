@extends('layouts.app')

@section('body')
    <header class="top-nav">
        <a href="{{ route('student.home') }}" class="brand">Listify</a>
        <nav>
            <a href="{{ route('student.feed') }}">Dean Lister Feed</a>
            <a href="{{ route('student.latest') }}">Latest</a>
            @auth
                <form action="{{ route('student.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="secondary">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </nav>
    </header>
    <main class="container">
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
@endsection