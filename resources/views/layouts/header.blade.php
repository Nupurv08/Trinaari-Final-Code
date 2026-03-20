<header class="site-header">
    <div class="nav-wrapper">
        <div class="brand-identity">
            <a href="{{ route('home') }}" class="logo-link">
                <img src="{{ asset('images/tinaarilogo.webp') }}" alt="Trinaari" class="brand-logo">
                <span class="brand-name">TRINAARI</span>
            </a>
        </div>

        <nav class="navigation">
            <ul class="menu-list">
                <li><a href="{{ route('home') }}" class="menu-item">HOME</a></li>
                <li class="has-dropdown">
                    <a href="#" class="menu-item">CATEGORIES</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('category.sarees') }}">SAREES</a></li>
                        <li><a href="{{ route('category.jewellery') }}">JEWELLERY</a></li>
                    </ul>
                </li>
                <li><a href="{{ url('/whats-new') }}" class="menu-item"> WHAT'S NEW</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <div class="search-wrapper">
                <button class="action-btn search-trigger" id="search-open" aria-label="Search">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </div>

            @if(Auth::check())
                <div id="auth-user" class="header-actions-group has-dropdown">
                    <a href="#" class="menu-item user-name-display">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-right: 5px; vertical-align: middle;">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        MY ACCOUNT
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('profile.edit') }}">MY PROFILE</a></li>
                        <li><a href="{{ url('/wishlist') }}">MY WISHLIST</a></li>
                       <li><a href="{{ route('orders.index') }}">MY ORDERS</a></li>
                        <li><hr style="border: 0; border-top: 1px solid rgba(11, 61, 46, 0.1); margin: 5px 0;"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="logout-link-btn">LOGOUT</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div id="auth-guest" class="header-actions-group" style="display: flex; align-items: center; gap: 15px;">
                    <div class="has-dropdown login-dropdown">
                        <a href="#" class="menu-item login-trigger">LOGIN</a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('login') }}">USER LOGIN</a></li>
                            <li><a href="{{ route('admin.login') }}">ADMIN LOGIN</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="menu-item register-btn">REGISTER</a>
                </div>
            @endif

            <div class="cart-wrapper">
                <a href="{{ route('cart.index') }}" class="cart-link" style="text-decoration: none; position: relative; display: flex; align-items: center;">
                    <div class="action-btn" aria-label="Cart">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    </div>
                    <span class="cart-count">{{ is_array(session('cart')) ? count(session('cart')) : 0 }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Search Overlay --}}
    <div id="search-overlay" class="search-overlay">
        <button class="close-search" id="search-close">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="search-form-wrapper">
            <h2 class="search-title">Search Our <span class="accent-text">Collection</span></h2>
            {{-- Pointing to a dedicated search route --}}
            <form action="{{ route('search') }}" method="GET" class="search-form">
                <input type="text" name="query" placeholder="Sarees, Jewellery, Banarasi..." id="search-input" autocomplete="off">
                <button type="submit" class="search-submit-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                <div id="search-suggestions" class="suggestions-box"></div>
            </form>
            <p class="search-hint">Try "Banarasi Saree" or "Kundan Necklace"</p>
        </div>
    </div>
</header>

<style>
    .logout-link-btn {
        width: 100%; background: none; border: none; padding: 10px 20px; text-align: left;
        color: #d9534f; font-family: 'Montserrat', sans-serif; font-size: 0.8rem;
        font-weight: 600; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: 0.3s;
    }
    .logout-link-btn:hover { background: #fff5f5; color: #c9302c; }

    /* Suggestions Styling */
    .suggestions-box {
        position: absolute; top: 100%; left: 0; width: 100%; background: white;
        z-index: 100; max-height: 300px; overflow-y: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
</style>

<script>
    const openBtn = document.getElementById('search-open');
    const closeBtn = document.getElementById('search-close');
    const overlay = document.getElementById('search-overlay');
    const input = document.getElementById('search-input');

    if(openBtn) {
        openBtn.addEventListener('click', () => {
            overlay.classList.add('active');
            setTimeout(() => input.focus(), 300);
        });
    }

    if(closeBtn) {
        closeBtn.addEventListener('click', () => {
            overlay.classList.remove('active');
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === "Escape") overlay.classList.remove('active');
    });
</script>