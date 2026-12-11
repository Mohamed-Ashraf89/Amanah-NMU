@extends('layouts.app')

@section('title', 'Edit Item — amanah')

@section('content')
    <div class="manage-top-bar">
        <div>
            <div class="manage-eyebrow">EDIT REPORT</div>
            <h1 class="manage-title">Update reported item</h1>
            <p class="manage-subtitle">Reference Code: <strong>{{ $item->reference_code }}</strong></p>
        </div>

        <a href="{{ url('/my-items') }}" class="btn btn-secondary">Back to My Items</a>
    </div>

    <section class="manage-section-card" style="max-width: 780px; margin: 0 auto;">
        @if ($errors->any())
            <div class="manage-section-card" style="padding: 12px 16px; margin-bottom: 16px; border-color: var(--nmu-red-border); background: var(--nmu-red-soft); color: var(--nmu-red); font-size: 0.82rem;">
                <ul style="margin-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/items/' . $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                <div>
                    <label for="title" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Item Title *</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $item->title) }}" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">
                </div>

                <div>
                    <label for="category" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Category *</label>
                    <select id="category" name="category" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px; background: #fff;">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->name }}" @selected(old('category', $item->category) === $cat->name)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="location" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Campus Location *</label>
                    <input id="location" name="location" type="text" value="{{ old('location', $item->location) }}" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">
                </div>

                <div>
                    <label for="found_date" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Date Found *</label>
                    <input id="found_date" name="found_date" type="date" value="{{ old('found_date', optional($item->found_date)->format('Y-m-d')) }}" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">
                </div>

                <div>
                    <label for="reference_id" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Partial ID / Serial Hint</label>
                    <input id="reference_id" name="reference_id" type="text" value="{{ old('reference_id', $item->partial_id) }}" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">
                </div>

                <div>
                    <label for="status" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Status</label>
                    <select id="status" name="status" style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px; background: #fff;">
                        @foreach (['Available', 'Pending Claim', 'Claimed'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $item->status) === $st)>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="contact_name" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Finder / Contact Name *</label>
                    <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name', $item->contact_name) }}" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">
                </div>

                <div>
                    <label for="contact_info" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Contact Info *</label>
                    <input id="contact_info" name="contact_info" type="text" value="{{ old('contact_info', $item->contact_info) }}" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="description" style="display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 6px;">Description *</label>
                    <textarea id="description" name="description" required style="width: 100%; min-height: 95px; padding: 10px 12px; border: 1px solid var(--border-subtle, #cbd5e1); border-radius: 8px;">{{ old('description', $item->description) }}</textarea>
                </div>
            </div>

            <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ url('/my-items') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </section>
@endsection