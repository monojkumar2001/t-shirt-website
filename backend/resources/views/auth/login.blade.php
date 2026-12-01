@extends('layouts.app')

@section('title', 'Login · Vitrine')

@section('content')
    <div style="max-width:420px;margin:4rem auto 0;">
        <div style="margin-bottom:1.25rem;">
            <div class="brand">Vitrine</div>
            <h1 style="margin:.35rem 0 .4rem;font-size:2rem;">Admin login</h1>
            <p class="muted" style="margin:0;">Sign in to manage products and the virtual store.</p>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', 'admin@vitrine.test') }}" required autofocus autocomplete="username">
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>

                <label style="display:flex;align-items:center;gap:.55rem;margin:0 0 1.25rem;font-size:.92rem;">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Remember me
                </label>

                <button class="btn" type="submit" style="width:100%;">Sign in</button>
            </form>
        </div>
    </div>
@endsection
