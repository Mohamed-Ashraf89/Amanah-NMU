@extends('layouts.app')

@section('title', $item->title . ' — amanah')

@section('content')
    @php
        $isOwner = auth()->check() && isset($item->user_id) && (int) $item->user_id === (int) auth()->id();
    @endphp

    <div style="margin-bottom: 16px;">
        <a href="{{ url('/') }}" style="font-size: 0.8rem; font-weight: 600; color: var(--nmu-slate);">← Back to search</a>
    </div>

    @if (session('status'))
        <div class="manage-section-card" style="padding: 12px 16px; margin-bottom: 16px; border-color: var(--nmu-red-border); background: var(--nmu-red-soft); color: var(--nmu-red); font-size: 0.82rem; font-weight: 600;">
            {{ session('status') }} — <a href="{{ url('/my-items') }}" style="text-decoration: underline;">Track status in My items</a>
        </div>
    @endif

    <div class="manage-section-card">
        <div class="match-card-top" style="margin-bottom: 10px;">
            <span class="match-code">{{ $item->reference_code }} · {{ $item->category }}</span>
            <span class="status-pill {{ $item->status === 'Available' ? 'status-available' : ($item->status === 'Pending Claim' ? 'status-pending' : 'status-claimed') }}">
                {{ $item->status }}
            </span>
        </div>

        <h1 style="font-size: 1.6rem; font-weight: 800; color: var(--nmu-ink); margin-bottom: 8px;">{{ $item->title }}</h1>
        <p style="font-size: 0.84rem; color: var(--nmu-muted); margin-bottom: 16px;">
            {{ $item->location }} @if($item->location_detail) · {{ $item->location_detail }} @endif · Found on {{ $item->found_date?->format('d M Y') }}
        </p>

        <p style="font-size: 0.9rem; color: var(--nmu-slate); line-height: 1.6; margin-bottom: 8px;">
            {{ $item->description }}
        </p>

        @if ($isOwner)
            <div style="margin-top: 14px; display: flex; gap: 10px;">
                <a href="{{ url('/items/' . $item->id . '/edit') }}" class="btn btn-secondary">Edit item</a>
                <a href="{{ url('/my-items') }}" class="btn btn-secondary">Manage in My items</a>
            </div>
        @endif
    </div>

    @unless ($isOwner)
        <section class="manage-section-card">
            <h2 style="font-size: 1.05rem; font-weight: 700; color: var(--nmu-ink); margin-bottom: 14px;">Submit a claim request</h2>

            @if ($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 0.85rem;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if ($item->status === 'Claimed')
                <p style="font-size: 0.85rem; color: var(--nmu-muted);">
                    This item has already been returned and marked as <strong>Claimed</strong>.
                </p>
            @elseif (!auth()->check())
                <p style="font-size: 0.86rem; color: var(--nmu-slate); margin-bottom: 12px;">
                    Please log in or create an account to submit a claim and get notified when the finder reviews it.
                </p>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ url('/login') }}" class="btn btn-primary">Log in to claim →</a>
                    <a href="{{ url('/register') }}" class="btn btn-secondary">Register</a>
                </div>
            @else
                <form action="{{ url('/items/' . $item->id . '/claim') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="claimer_name" class="form-label">Your full name</label>
                        <input type="text" id="claimer_name" name="claimer_name" class="form-control" value="{{ old('claimer_name', auth()->user()->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="claimer_contact" class="form-label">Contact (Email or Phone)</label>
                        <input type="text" id="claimer_contact" name="claimer_contact" class="form-control" value="{{ old('claimer_contact', auth()->user()->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="verification_detail" class="form-label">Verification details (to prove ownership)</label>
                        <textarea id="verification_detail" name="verification_detail" rows="3" class="form-control" required>{{ old('verification_detail') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit claim request →</button>
                </form>
            @endif
        </section>
    @endunless
@endsection