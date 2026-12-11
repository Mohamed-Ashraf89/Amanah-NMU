@extends('layouts.app')

@section('title', 'Home & Quick ID Search — amanah')

@section('content')
    <section class="hero-grid">
        <div>
            <p class="hero-eyebrow">LOST & FOUND, WITH CARE</p>
            <h1 class="hero-title">Lost something?<br>Let’s find its way back.</h1>
            <p class="hero-subtitle">
                A small act of honesty can mean everything. Search for what you’ve lost, or help someone find what matters.
            </p>
        </div>

        <aside class="hero-card">
            <div class="hero-card-ar">أمانة</div>
            <div class="hero-card-title">More than an item.<br>Someone’s peace of mind.</div>
            <p class="hero-card-sub">Found it? Keep it safe. Report it here.</p>
        </aside>
    </section>

    <section class="search-panel">
        <form action="{{ url('/') }}" method="GET">
            @if (!empty($selectedCategory))
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif

            <div class="search-row">
                <input
                    type="text"
                    name="q"
                    value="{{ $query }}"
                    class="search-input"
                    placeholder="Enter an ID, reference code, or keyword..."
                >
                <button type="submit" class="btn btn-primary">Search items →</button>
            </div>

            <div class="quick-lookup-label">QUICK LOOKUP</div>
            <p class="quick-lookup-hint">Select a category below, then enter an ID, reference code, or item details above.</p>
        </form>
    </section>

    <section>
        @if (! $hasSubmittedSearch)
            <div class="find-header">
                <h2>Find your item</h2>
                <span>Search first · One match at a time</span>
            </div>
        @else
            <div class="results-header-row">
                <h2 class="results-heading">{{ $matches->count() === 1 ? 'Matched item' : 'Matched items' }}</h2>
                <span class="results-meta">
                    {{ $matches->count() }} {{ $matches->count() === 1 ? 'match' : 'matches' }}{{ $query !== '' ? ' · ' . $query : '' }}
                </span>
            </div>
        @endif

        <div class="category-pills">
            @foreach ($categories as $cat)
                @php
                    $isActive = ($selectedCategory === $cat);
                    $nextCat = $isActive ? null : $cat;
                @endphp
                <a
                    href="{{ url('/?' . http_build_query(array_filter(['category' => $nextCat, 'q' => $query]))) }}"
                    class="category-pill {{ $isActive ? 'active' : '' }}"
                >
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        @if (! $hasSubmittedSearch)
            <div class="search-stage-box">
                <div class="stage-prompt">
                    <div class="stage-eyebrow">YOUR SEARCH STARTS HERE</div>
                    @if ($hasDraftInput)
                        <h3 class="stage-title">Ready to check your item?</h3>
                        <p class="stage-desc">
                            {{ $selectedCategory ? $selectedCategory . ' selected' : 'Category not selected' }}
                            @if ($query !== '')
                                · Reference {{ $query }} entered.
                            @else
                                .
                            @endif
                            <br>
                            Select "Search items" to check for a match.
                        </p>
                    @else
                        <h3 class="stage-title">Select a category. Tell us what you lost.</h3>
                        <p class="stage-desc">
                            Choose a category above, then enter your ID, reference code, or item details in the search bar.<br>
                            Check for a match without browsing public item listings.
                        </p>
                    @endif
                </div>
            </div>
        @elseif ($matches->isEmpty())
            <div class="search-stage-box">
                <div class="stage-prompt">
                    <div class="stage-eyebrow">NO MATCH FOUND</div>
                    <h3 class="stage-title">No matching items found.</h3>
                    <p class="stage-desc">Try another keyword, ID, or category.</p>
                </div>
            </div>
        @else
            <div class="matched-grid">
                @foreach ($matches as $match)
                    <article class="match-card">
                        <div>
                            <div class="match-card-top">
                                <span class="match-code">{{ $match->reference_code }}</span>
                                <span class="status-badge-available">{{ $match->status }}</span>
                            </div>
                            <div class="match-cat-label">{{ $match->category }}</div>
                            <h3 class="match-title">{{ $match->title }}</h3>
                            <p class="match-location">{{ $match->location }}</p>
                        </div>

                        <div class="match-card-footer">
                            <span>{{ $match->reference_code }} · {{ $match->found_date?->format('d M') }}</span>
                            <a href="{{ url('/items/' . $match->id) }}" class="match-link">View details & claim →</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="cta-strip-banner">
            <div>
                <h3>Be the reason someone feels relieved.</h3>
                <p>Report a found item. A few details can make all the difference.</p>
            </div>
            <a href="{{ url('/items/create') }}" class="btn btn-outline-red">Report a found item →</a>
        </div>
    </section>
@endsection