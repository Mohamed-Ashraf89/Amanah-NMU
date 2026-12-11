@extends('layouts.app')

@section('title', 'My Items & Manage — amanah')

@section('content')
    @if (session('status'))
        <div class="manage-section-card" style="padding: 12px 16px; margin-bottom: 16px; border-color: var(--nmu-red-border); background: var(--nmu-red-soft); color: var(--nmu-red); font-size: 0.82rem; font-weight: 600;">
            {{ session('status') }}
        </div>
    @endif

    <div class="manage-top-bar">
        <div>
            <div class="manage-eyebrow">YOUR AMANAH</div>
            <h1 class="manage-title">A little care, all in one place.</h1>
            <p class="manage-subtitle">Manage your reported items and track your claim requests.</p>
        </div>

        <a href="{{ url('/items/create') }}" class="btn btn-primary">+ Report found item</a>
    </div>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Reported items</span>
                <span class="stat-number">{{ str_pad((string) $totalReported, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <p class="stat-caption">Every item is a chance to help.</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Claims to review</span>
                <span class="stat-number">{{ str_pad((string) $pendingClaimsCount, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <p class="stat-caption">A possible reunion is waiting.</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Item returned</span>
                <span class="stat-number">{{ str_pad((string) $totalClaimed, 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <p class="stat-caption">One less thing to worry about.</p>
        </div>
    </section>

    <section class="manage-section-card">
        <div class="manage-card-header">
            <h2>My reported items</h2>
            <form action="{{ url('/my-items') }}" method="GET">
                <select name="status" class="filter-select-mini" aria-label="Filter by status" onchange="this.form.submit()">
                    <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>All statuses</option>
                    <option value="available" {{ ($statusFilter ?? '') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="pending claim" {{ ($statusFilter ?? '') === 'pending claim' ? 'selected' : '' }}>Pending Claim</option>
                    <option value="claimed" {{ ($statusFilter ?? '') === 'claimed' ? 'selected' : '' }}>Claimed</option>
                </select>
            </form>
        </div>

        <div class="items-table-wrap">
            <table class="items-table">
                <thead>
                    <tr>
                        <th>ITEM</th>
                        <th>FOUND ON</th>
                        <th>UPDATE STATUS</th>
                        <th style="text-align: right;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reportedItems as $item)
                        @php
                            $statusClass = match($item->status) {
                                'Pending Claim' => 'status-pending',
                                'Claimed' => 'status-claimed',
                                default => 'status-available',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="row-item-title">{{ $item->title }}</div>
                                <div class="row-item-sub">{{ $item->reference_code }} · {{ $item->location }}</div>
                            </td>
                            <td>
                                <span class="row-date">{{ $item->found_date?->format('d M Y') }}</span>
                            </td>
                            <td>
                                @if ($item->status === 'Claimed')
                                    <span class="status-pill status-claimed">Claimed</span>
                                @else
                                    <form action="{{ url('/items/' . $item->id . '/status') }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="status-pill {{ $statusClass }}" onchange="this.form.submit()" style="cursor: pointer;">
                                            <option value="Available" {{ $item->status === 'Available' ? 'selected' : '' }}>Available</option>
                                            <option value="Pending Claim" {{ $item->status === 'Pending Claim' ? 'selected' : '' }}>Pending Claim</option>
                                            <option value="Claimed" {{ $item->status === 'Claimed' ? 'selected' : '' }}>Claimed</option>
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ url('/items/' . $item->id) }}" class="action-edit">View</a>
                                    <a href="{{ url('/items/' . $item->id . '/edit') }}" class="action-edit">Edit</a>
                                    <form action="{{ url('/items/' . $item->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-delete" style="background: none; border: none; cursor: pointer; font-family: inherit; font-weight: 600;">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--nmu-muted); padding: 20px;">
                                No reported items yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="table-footer-note">Status options: Available · Pending Claim · Claimed</p>
    </section>

    <section style="margin-bottom: 24px;">
        <div class="claims-header">
            <h2>Claim requests on my items</h2>
            <span class="awaiting-badge">{{ $pendingClaimsCount }} awaiting review</span>
        </div>

        <div class="claims-grid">
            @forelse ($claimRequests as $claim)
                <article class="claim-card">
                    <div class="claim-top">
                        <span class="claimer-name">{{ $claim->claimer_name }}</span>
                        <span class="claim-date">{{ $claim->created_at?->format('d M') }}</span>
                    </div>
                    <div class="claim-item-ref">
                        {{ $claim->item?->title }} · {{ $claim->item?->reference_code }}
                    </div>
                    <p class="claim-quote">“{{ $claim->verification_detail }}”</p>
                    <div class="claim-actions">
                        <form action="{{ url('/claims/' . $claim->id . '/approve') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-claim-approve">Approve claim</button>
                        </form>
                        <form action="{{ url('/claims/' . $claim->id . '/reject') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-claim-reject">Reject</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="claim-card" style="grid-column: 1 / -1; color: var(--nmu-muted); font-size: 0.84rem;">
                    No pending claim requests right now.
                </div>
            @endforelse
        </div>
    </section>

    <section>
        <div class="claims-header">
            <h2>My submitted claims</h2>
            <span class="awaiting-badge">{{ $mySubmittedClaims->count() }} total</span>
        </div>

        <div class="claims-grid">
            @forelse ($mySubmittedClaims as $myClaim)
                @php
                    $claimPillClass = match($myClaim->status) {
                        'Approved' => 'status-available',
                        'Rejected' => 'status-claimed',
                        default => 'status-pending',
                    };
                @endphp
                <article class="claim-card">
                    <div class="claim-top">
                        <span class="claimer-name">{{ $myClaim->item?->title ?? 'Item' }}</span>
                        <span class="status-pill {{ $claimPillClass }}">{{ $myClaim->status }}</span>
                    </div>
                    <div class="claim-item-ref">
                        {{ $myClaim->item?->reference_code }} · {{ $myClaim->item?->location }}
                    </div>
                    <p class="claim-quote">“{{ $myClaim->verification_detail }}”</p>

                    @if ($myClaim->status === 'Approved' && $myClaim->item)
                        <div style="margin-top: 10px; padding: 10px 12px; border-radius: 10px; background: #ECFDF5; border: 1px solid #A7F3D0; font-size: 0.82rem; color: #065F46;">
                            <strong>Approved! Contact the finder to collect your item:</strong><br>
                            Name: {{ $myClaim->item->contact_name }}<br>
                            Contact: {{ $myClaim->item->contact_info }}
                        </div>
                    @elseif ($myClaim->status === 'Rejected')
                        <p style="font-size: 0.8rem; color: var(--nmu-muted); margin-top: 8px;">
                            Your verification details did not match this item.
                        </p>
                    @else
                        <p style="font-size: 0.8rem; color: var(--nmu-muted); margin-top: 8px;">
                            Waiting for the finder to review your verification details.
                        </p>
                    @endif
                </article>
            @empty
                <div class="claim-card" style="grid-column: 1 / -1; color: var(--nmu-muted); font-size: 0.84rem;">
                    You haven't submitted any claim requests yet.
                </div>
            @endforelse
        </div>
    </section>
@endsection