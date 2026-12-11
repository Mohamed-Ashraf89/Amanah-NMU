@extends('layouts.app')

@section('title', 'Report Found Item — amanah')

@section('content')
    <div class="breadcrumb-trail">
        <a href="{{ url('/') }}">Find an item</a> / <span>Report found item</span>
    </div>

    <div class="report-header">
        <h1>A good deed starts here.</h1>
        <p>Found something? Share a few details to help it find its way home.</p>
    </div>

    <div class="report-layout">
        {{-- Main Form Card --}}
        <section class="form-card">
            <form action="{{ url('/items/create') }}" method="POST">
                @csrf

                <div class="form-card-head">
                    <h2 class="form-section-title" style="margin-bottom: 0;">01 / Item details</h2>
                    <span class="form-required-note">* Required fields</span>
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Item title <span class="req-star">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control"
                        placeholder="e.g. University student ID"
                        required
                    >
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="category" class="form-label">Category <span class="req-star">*</span></label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Select a category</option>
                            <option value="IDs & Cards">IDs & Cards</option>
                            <option value="Documents">Documents</option>
                            <option value="Wallets & Keys">Wallets & Keys</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Bags">Bags</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reference_id" class="form-label">ID / reference code (optional)</label>
                        <input
                            type="text"
                            id="reference_id"
                            name="reference_id"
                            class="form-control"
                            placeholder="e.g. Last 4 digits of an ID"
                        >
                        <p class="form-hint">Only share a partial ID. Never enter a full personal number.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description <span class="req-star">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-textarea"
                        placeholder="Describe the item, its color, and any distinctive features."
                        required
                    ></textarea>
                    <p class="form-hint">Keep one identifying detail private for ownership verification.</p>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="location" class="form-label">Found location <span class="req-star">*</span></label>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            class="form-control"
                            placeholder="e.g. Central Library, reading hall"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="found_date" class="form-label">Date found <span class="req-star">*</span></label>
                        <input
                            type="date"
                            id="found_date"
                            name="found_date"
                            class="form-control"
                            required
                        >
                    </div>
                </div>

                <div class="form-section-divider">
                    <h2 class="form-section-title">02 / Your contact details</h2>
                    <p class="form-section-sub">So the owner can get in touch about the item.</p>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="contact_name" class="form-label">Contact name <span class="req-star">*</span></label>
                            <input
                                type="text"
                                id="contact_name"
                                name="contact_name"
                                class="form-control"
                                placeholder="Your full name"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact_info" class="form-label">Email or phone <span class="req-star">*</span></label>
                            <input
                                type="text"
                                id="contact_info"
                                name="contact_info"
                                class="form-control"
                                placeholder="name@example.com or phone number"
                                required
                            >
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ url('/') }}" class="btn btn-outline-red">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit found item →</button>
                </div>
            </form>
        </section>

        {{-- Right Side Guidance Column --}}
        <aside>
            <div class="tips-card">
                <h3 style="color: var(--nmu-red); font-size: 1.05rem; line-height: 1.25; margin-bottom: 14px;">
                    A little detail.<br>A big difference.
                </h3>

                <ul class="tips-numbered-list">
                    <li>
                        <span class="tip-num">01</span>
                        <span>Be specific about where you found it.</span>
                    </li>
                    <li>
                        <span class="tip-num">02</span>
                        <span>Keep personal information private.</span>
                    </li>
                    <li>
                        <span class="tip-num">03</span>
                        <span>Ask the owner to describe a detail only they would know.</span>
                    </li>
                </ul>
            </div>

            <div class="handle-care-card">
                <h4>Handle with care</h4>
                <p>Please keep the item in a safe place while a claim is reviewed.</p>
            </div>
        </aside>
    </div>
@endsection