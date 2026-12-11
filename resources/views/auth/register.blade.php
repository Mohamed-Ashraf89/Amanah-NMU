@extends('layouts.app')

@section('title', 'Create account — amanah')

@section('content')
    <div class="auth-wrapper">
        <div class="auth-header">
            <div class="auth-eyebrow">A PLACE FOR THINGS TO FIND THEIR PEOPLE</div>
            <h1 class="auth-title">Good things start with you.</h1>
            <p class="auth-subtitle">Join a community built on honesty and care.</p>
        </div>

        <section class="auth-card">
            <h2 class="auth-card-title">Create your account</h2>

            @if ($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="Your full name"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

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
                    <label for="phone" class="form-label">Phone number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-control"
                        placeholder="e.g. +20 100 000 0000"
                        value="{{ old('phone') }}"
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
                            placeholder="Create a password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password-btn"
                            onclick="const i = document.getElementById('password'); const isPwd = i.type === 'password'; i.type = isPwd ? 'text' : 'password'; this.textContent = isPwd ? 'Hide' : 'Show';"
                        >Show</button>
                    </div>
                    <p class="form-hint">Use at least 8 characters, including a letter and a number.</p>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm password</label>
                    <div class="password-field-wrap">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Re-enter your password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-password-btn"
                            onclick="const i = document.getElementById('password_confirmation'); const isPwd = i.type === 'password'; i.type = isPwd ? 'text' : 'password'; this.textContent = isPwd ? 'Hide' : 'Show';"
                        >Show</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Create account →</button>
            </form>

            <p class="auth-switch">
                Already have an account? <a href="{{ url('/login') }}">Log in</a>
            </p>
        </section>

        <p class="auth-bottom-tagline">Lost things. Found hope.</p>
    </div>
@endsection