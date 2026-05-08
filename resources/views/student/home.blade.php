@extends('layouts.student')

@section('content')
    <section class="hero">
        <h1>LISTIFY — Dean Lister Management</h1>
        <p>Professional publishing platform for verified dean lister achievements.</p>
    </section>

    <section class="grid cols-3">
        <article class="card stat-card">
            <div class="stat-value">{{ $latestDeanListers->count() }}</div>
            <div class="stat-label">Latest Entries</div>
            <div class="stat-icon">★</div>
        </article>
        <article class="card stat-card">
            <div class="stat-value">{{ $departments->count() }}</div>
            <div class="stat-label">Departments</div>
            <div class="stat-icon">▦</div>
        </article>
        <article class="card stat-card">
            <div class="stat-value">{{ $latestAnnouncements->count() }}</div>
            <div class="stat-label">Announcements</div>
            <div class="stat-icon">◉</div>
        </article>
    </section>
@endsection