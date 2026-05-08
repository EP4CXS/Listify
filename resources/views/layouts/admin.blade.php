@extends('layouts.app')

@section('body')
    <div class="dashboard-shell">
        <aside class="sidebar">
            <h2>Listify</h2>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.dean-listers.index') }}">Dean Listers</a>
                <a href="{{ route('admin.departments.index') }}">Departments</a>
                <form action="{{ route('admin.logout') }}" method="POST" style="margin-top: 2rem;">
                    @csrf
                    <button type="submit" class="secondary" style="width: 100%;">Logout</button>
                </form>
            </nav>
        </aside>
        <main class="dashboard-main">
            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
@endsection