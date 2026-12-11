@extends('layouts.app')

@section('title', 'Log in — amanah')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-header">
            <div class="auth-eyebrow">A PLACE FOR THINGS TO FIND THEIR PEOPLE</div>
            <h1 class="auth-title">Welcome back.</h1>
            <p class="auth-subtitle">A little care can bring someone a lot of relief.</p>
        </div>

        <section class="auth-card">
            <h2 class="auth-card-title">Log in to Amanah</h2>

            @if ($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="you@example.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-field-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password-btn"
                            onclick="const i = document.getElementById('password'); const isPwd = i.type === 'password'; i.type = isPwd ? 'text' : 'password'; this.textContent = isPwd ? 'Hide' : 'Show';"
                        >Show</button>
                    </div>
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>

                <button type="submit" class="btn btn-primary btn-full">Log in →</button>
            </form>

            <p class="auth-switch">
                New to Amanah? <a href="{{ url('/register') }}">Create an account</a>
            </p>
        </section>

        <p class="auth-bottom-tagline">Lost things. Found hope.</p>
    </div>
@endsection