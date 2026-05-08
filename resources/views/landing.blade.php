@extends('layouts.app')

@section('body')
    <main class="container landing" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 10;">
        <section class="hero" style="text-align: center; max-width: 700px; z-index: 20;">
            <h1>Listify</h1>
            <p>Dean Lister Management System for publishing and browsing student achievements.</p>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('get-started') }}" class="btn">Get Started</a>
            </div>
        </section>
    </main>
@endsection