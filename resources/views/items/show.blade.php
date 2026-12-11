@extends('layouts.app')

@section('title', 'Item Details & Claim — amanah')

@section('content')
    @php
        $itemsCatalog = [
            1 => [
                'category' => 'IDs & Cards',
                'status' => 'Available',
                'title' => 'University student ID',
                'ref' => 'AMN-2048',
                'partial_id' => '•••• •••• 4821',
                'location' => 'Central Library',
                'location_sub' => 'Reading hall, ground floor',
                'date_found' => '18 May 2025',
                'about' => 'A university student ID card in a clear cardholder, found near the reading tables. The card is safe and in good condition. Please describe the name and university on the card to verify ownership.',
            ],
            2 => [
                'category' => 'Electronics',
                'status' => 'Available',
                'title' => 'Black USB Flash Drive 64GB',
                'ref' => 'AMN-2091',
                'partial_id' => 'Serial ending in ••89',
                'location' => 'Engineering Building',
                'location_sub' => 'Computer Lab 2, second floor',
                'date_found' => '21 May 2025',
                'about' => 'A matte black USB flash drive found plugged into a lab workstation. Describe the color of the lanyard or a folder name inside to verify ownership.',
            ],
            3 => [
                'category' => 'Wallets & Keys',
                'status' => 'Available',
                'title' => 'Brown Leather Wallet',
                'ref' => 'AMN-2114',
                'partial_id' => 'Tag #W-305',
                'location' => 'Central Plaza',
                'location_sub' => 'Near main seating area',
                'date_found' => '24 May 2025',
                'about' => 'A bifold brown leather wallet kept safely after being found near the benches. Share distinguishing details such as card slots or an inner mark.',
            ],
        ];

        $item = $itemsCatalog[$itemId ?? 1] ?? $itemsCatalog[1];
    @endphp

    <div class="breadcrumb-trail">
        <a href="{{ url('/') }}">Find an item</a> / <span>{{ $item['ref'] }}</span>
    </div>

    <div class="report-header">
        <h1>A familiar item. One step closer.</h1>
        <p>Check the details and tell the finder why this item belongs to you.</p>
    </div>

    <div class="details-layout">
        {{-- Left Column: Item Details --}}
        <div>
            <section class="detail-card">
                <div class="detail-top-row">
                    <span class="detail-category">{{ $item['category'] }}</span>
                    <span class="status-badge-available">{{ $item['status'] }}</span>
                </div>

                <h2 class="detail-title">{{ $item['title'] }}</h2>

                <div class="reference-box">
                    <div class="reference-label">ITEM REFERENCE</div>
                    <div class="reference-code">{{ $item['ref'] }}</div>
                    <div class="reference-sub">Personal ID {{ $item['partial_id'] }}</div>
                </div>

                <div class="detail-meta-grid">
                    <div>
                        <div class="meta-label">FOUND LOCATION</div>
                        <div class="meta-value">{{ $item['location'] }}</div>
                        <div class="meta-sub">{{ $item['location_sub'] }}</div>
                    </div>

                    <div>
                        <div class="meta-label">DATE FOUND</div>
                        <div class="meta-value">{{ $item['date_found'] }}</div>
                        <div class="meta-sub">Reference: {{ $item['ref'] }}</div>
                    </div>
                </div>

                <h3 class="about-title">About this item</h3>
                <p class="about-text">{{ $item['about'] }}</p>
            </section>

            <div class="safe-return-card">
                <h4>A safe return starts with care.</h4>
                <p>Verify ownership before arranging a handover. Choose a public place to meet.</p>
            </div>
        </div>

        {{-- Right Column: Claim Form --}}
        <div>
            <section class="detail-card">
                <h2 class="form-section-title" style="font-size: 1.25rem; margin-bottom: 4px;">Is this yours?</h2>
                <p class="form-section-sub">Send a request to the finder with a detail that helps prove ownership.</p>

                <form action="{{ url('/items/' . ($itemId ?? 1) . '/claim') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="claimer_name" class="form-label">Your full name <span class="req-star">*</span></label>
                        <input
                            type="text"
                            id="claimer_name"
                            name="claimer_name"
                            class="form-control"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="claimer_contact" class="form-label">Email or phone <span class="req-star">*</span></label>
                        <input
                            type="text"
                            id="claimer_contact"
                            name="claimer_contact"
                            class="form-control"
                            placeholder="How can the finder reach you?"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="verification_detail" class="form-label">Ownership verification <span class="req-star">*</span></label>
                        <textarea
                            id="verification_detail"
                            name="verification_detail"
                            class="form-textarea"
                            placeholder="Tell us the name on the card, the university, or another identifying detail."
                            required
                        ></textarea>
                        <p class="form-hint">Only share what is needed to verify the item.</p>
                    </div>

                    <div class="claim-notice-box">
                        Your request will be reviewed before the item is marked as claimed.
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">Submit claim request →</button>
                </form>
            </section>

            <div class="back-link-row">
                Not your item? <a href="{{ url('/') }}">Back to all items ↗</a>
            </div>
        </div>
    </div>
@endsection