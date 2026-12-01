@extends('layouts.app')

@section('title', 'Dashboard · Vitrine')

@section('content')
    <div class="topbar">
        <div>
            <div class="brand">Vitrine</div>
            <h1 style="margin:.25rem 0 0;font-size:1.85rem;">Dashboard</h1>
            <p class="muted" style="margin:.35rem 0 0;">Signed in as {{ auth()->user()->email }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-ghost" type="submit">Log out</button>
        </form>
    </div>

    <div class="card">
        <div class="stats">
            <div class="stat">
                <strong>{{ $productCount }}</strong>
                <span class="muted">Products</span>
            </div>
            <div class="stat">
                <strong>{{ $categoryCount }}</strong>
                <span class="muted">Categories</span>
            </div>
            <div class="stat">
                <strong>{{ $vitrineCount }}</strong>
                <span class="muted">In Vitrine</span>
            </div>
        </div>

        <p class="muted" style="margin:1.4rem 0 0;">
            API: <a href="{{ url('/api/vitrine') }}" target="_blank" rel="noreferrer">/api/vitrine</a>
        </p>
    </div>
@endsection
