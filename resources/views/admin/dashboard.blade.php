@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1>Dashboard</h1>
    </div>
    
    <section class="grid cols-3">
        <article class="card stat-card">
            <div class="stat-value">{{ $totalDeanListers }}</div>
            <div class="stat-label">Total Dean Listers</div>
            <div class="stat-icon">★</div>
        </article>
        <article class="card stat-card">
            <div class="stat-value">{{ $publishedCount }}</div>
            <div class="stat-label">Published</div>
            <div class="stat-icon">✓</div>
        </article>
        <article class="card stat-card">
            <div class="stat-value">{{ $departmentCount }}</div>
            <div class="stat-label">Departments</div>
            <div class="stat-icon">▦</div>
        </article>
    </section>
@endsection