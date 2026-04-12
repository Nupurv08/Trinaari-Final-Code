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
            {{-- SEARCH SECTION --}}
            <div class="search-wrapper">
                <form action="{{ route('search') }}" method="GET" id="header-search-form" style="display: flex; align-items: center; position: relative;">
                    <input type="text" name="query" id="header-search-input" placeholder="Search..." 
                           style="border: none; border-bottom: 1px solid #c5a059; outline: none; padding: 5px; width: 0; opacity: 0; transition: 0.4s; font-family: 'Montserrat', sans-serif; font-size: 0.8rem;">
                    
                    <button type="button" class="action-btn" id="header-search-trigger" style="background: none; border: none; cursor: pointer; padding: 5px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </form>
            </div>

            @auth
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
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 0;">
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
            @endauth

            <div class="cart-wrapper">
                {{-- Dynamic link based on Auth --}}
                <a href="{{ Auth::check() ? route('cart.index') : route('login') }}" class="cart-link" style="text-decoration: none; position: relative; display: flex; align-items: center;">
                    <div class="action-btn" aria-label="Cart">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                    </div>
                    {{-- FIXED: Global Cart Count variable from AppServiceProvider --}}
                    <span class="cart-count">{{ $cartCount ?? 0 }}</span>
                </a>
            </div>
        </div>
    </div>
</header>

<style>
    /* Cart Count Badge Styling */
    .cart-count {
        position: absolute;
        top: -8px;
        right: -10px;
        background: #c5a059; /* Trinaari Gold */
        color: white;
        font-size: 0.7rem;
        padding: 2px 6px;
        border-radius: 50%;
        font-weight: 700;
        min-width: 18px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .logout-link-btn {
        width: 100%;
        background: none;
        border: none;
        padding: 12px 20px;
        text-align: left;
        color: #d9534f;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: block;
        outline: none;
    }

    .logout-link-btn:hover {
        background: #fff5f5;
        color: #c9302c;
        padding-left: 25px;
    }

    .dropdown-menu {
        border: none !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
        min-width: 200px;
        padding: 10px 0 !important;
        background: #fff;
        z-index: 1000;
        position: absolute;
    }
   @media (max-width: 991px) {
        .mobile-toggle { display: block; border: none; background: none; color: #073327; cursor: pointer; padding: 5px; }
        
        /* Sidebar Menu */
        .navigation { position: fixed; top: 0; left: -100%; width: 280px; height: 100vh; background: #fff; transition: 0.4s; box-shadow: 10px 0 30px rgba(0,0,0,0.1); z-index: 2000; }
        .navigation.active { left: 0; }
        .nav-header { display: flex; justify-content: space-between; align-items: center; padding: 25px; border-bottom: 1px solid #eee; }
        #menu-close { background: none; border: none; font-size: 2rem; color: #c5a059; cursor: pointer; }
        .navigation .menu-list { flex-direction: column; padding: 30px; gap: 20px; }
        
        /* Layout Fixes */
        .desktop-only-text, .mobile-hide-icon { display: none !important; }
        .brand-name { font-size: 1.2rem; letter-spacing: 1px; }
        .brand-logo { width: 30px; }
        .nav-wrapper { height: 65px; padding: 0 15px; }
        .header-actions { gap: 12px; }
    }
</style>

<script>
    // Search Box Toggle
    document.getElementById('header-search-trigger').addEventListener('click', function(e) {
        const input = document.getElementById('header-search-input');
        const form = document.getElementById('header-search-form');
        
        if (input.style.width === '0px' || input.style.opacity === '0') {
            input.style.width = '180px';
            input.style.opacity = '1';
            input.focus();
        } else {
            if (input.value.trim() !== "") {
                form.submit();
            } else {
                input.style.width = '0px';
                input.style.opacity = '0';
            }
        }
    });

    document.getElementById('header-search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (this.value.trim() !== "") {
                document.getElementById('header-search-form').submit();
            }
        }
    });
</script>