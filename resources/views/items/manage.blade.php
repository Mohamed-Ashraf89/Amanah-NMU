@extends('layouts.app')

@section('title', 'My Items & Manage — amanah')

@section('content')
    @php
        $reportedItems = [
            [
                'id' => 1,
                'title' => 'University student ID',
                'meta' => 'AMN-2048 · Central Library',
                'found_on' => '18 May 2025',
                'status' => 'Available',
                'status_class' => 'status-available',
            ],
            [
                'id' => 2,
                'title' => 'Blue document folder',
                'meta' => 'AMN-2046 · Metro Station',
                'found_on' => '17 May 2025',
                'status' => 'Pending Claim',
                'status_class' => 'status-pending',
            ],
            [
                'id' => 3,
                'title' => 'Olive canvas tote bag',
                'meta' => 'AMN-2044 · Community Center',
                'found_on' => '16 May 2025',
                'status' => 'Claimed',
                'status_class' => 'status-claimed',
            ],
            [
                'id' => 4,
                'title' => 'Keys with a leather keyring',
                'meta' => 'AMN-2047 · City Park',
                'found_on' => '15 May 2025',
                'status' => 'Available',
                'status_class' => 'status-available',
            ],
        ];

        $claimRequests = [
            [
                'name' => 'Omar Hassan',
                'date' => '18 May',
                'item' => 'University student ID · AMN-2048',
                'message' => '“The card has my name and the engineering faculty printed on it.”',
            ],
            [
                'name' => 'Lina Mahmoud',
                'date' => '18 May',
                'item' => 'Blue document folder · AMN-2046',
                'message' => '“There are three course certificates and a handwritten note inside.”',
            ],
        ];
    @endphp

    <div class="manage-top-bar">
        <div>
            <div class="manage-eyebrow">YOUR AMANAH</div>
            <h1 class="manage-title">A little care, all in one place.</h1>
            <p class="manage-subtitle">Manage your reported items and help the right owners find them.</p>
        </div>

        <a href="{{ url('/items/create') }}" class="btn btn-primary">+ Report found item</a>
    </div>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Reported items</span>
                <span class="stat-number">04</span>
            </div>
            <p class="stat-caption">Every item is a chance to help.</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Claims to review</span>
                <span class="stat-number">02</span>
            </div>
            <p class="stat-caption">A possible reunion is waiting.</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Item returned</span>
                <span class="stat-number">01</span>
            </div>
            <p class="stat-caption">One less thing to worry about.</p>
        </div>
    </section>

    <section class="manage-section-card">
        <div class="manage-card-header">
            <h2>My reported items</h2>
            <select class="filter-select-mini" aria-label="Filter by status">
                <option value="all">All statuses</option>
                <option value="available">Available</option>
                <option value="pending">Pending Claim</option>
                <option value="claimed">Claimed</option>
            </select>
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
                    @foreach ($reportedItems as $item)
                        <tr>
                            <td>
                                <div class="row-item-title">{{ $item['title'] }}</div>
                                <div class="row-item-sub">{{ $item['meta'] }}</div>
                            </td>
                            <td>
                                <span class="row-date">{{ $item['found_on'] }}</span>
                            </td>
                            <td>
                                <span class="status-pill {{ $item['status_class'] }}">
                                    {{ $item['status'] }} ↓
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a href="{{ url('/items/' . $item['id']) }}" class="action-edit">Edit</a>
                                    <a href="{{ url('/my-items') }}" class="action-delete">Delete</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="table-footer-note">Status options: Available · Pending Claim · Claimed</p>
    </section>

    <section>
        <div class="claims-header">
            <h2>Claim requests</h2>
            <span class="awaiting-badge">2 awaiting review</span>
        </div>

        <div class="claims-grid">
            @foreach ($claimRequests as $claim)
                <article class="claim-card">
                    <div class="claim-top">
                        <span class="claimer-name">{{ $claim['name'] }}</span>
                        <span class="claim-date">{{ $claim['date'] }}</span>
                    </div>
                    <div class="claim-item-ref">{{ $claim['item'] }}</div>
                    <p class="claim-quote">{{ $claim['message'] }}</p>
                    <div class="claim-actions">
                        <button type="button" class="btn-claim-approve">Approve claim</button>
                        <button type="button" class="btn-claim-reject">Reject</button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection