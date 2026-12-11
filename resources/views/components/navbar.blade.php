<header class="navbar">
    <div class="container navbar-inner">
        <div class="brand-group">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-en">amanah</span>
                <span class="brand-ar">أمانة</span>
            </a>

            <nav class="nav-links">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Find an item</a>
                <a href="{{ url('/items/create') }}" class="{{ request()->is('items/create') ? 'active' : '' }}">Report found item</a>
                <a href="{{ url('/my-items') }}" class="{{ request()->is('my-items') ? 'active' : '' }}">My items</a>
            </nav>
        </div>

        <div class="nav-actions">
            @auth
                <span class="nav-login" style="cursor: default;">{{ auth()->user()->name }}</span>
                <form action="{{ url('/logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary">Log out</button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="nav-login">Log in</a>
                <a href="{{ url('/register') }}" class="btn btn-primary">Create account</a>
            @endauth
        </div>
    </div>
</header>