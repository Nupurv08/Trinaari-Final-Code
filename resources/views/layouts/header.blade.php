<header class="site-header">
    <div class="nav-wrapper">
        <div class="brand-identity">
            <a href="{{ url('/') }}" class="logo-link">
                <img src="{{ asset('images/tinaarilogo.webp') }}" alt="Trinaari" class="brand-logo">
                <span class="brand-name">TRINAARI</span>
            </a>
        </div>

        <nav class="navigation">
            <ul class="menu-list">
                <li><a href="{{ url('/') }}" class="menu-item">HOME</a></li>
                <li class="has-dropdown">
                    <a href="#" class="menu-item">CATEGORIES</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/sarees') }}">SAREES</a></li>
                        <li><a href="{{ url('/jewellery') }}">JEWELLERIES</a></li>
                        <li><a href="{{ url('/offers') }}">NEW OFFERS</a></li>
                    </ul>
                </li>
                <li><a href="{{ url('/whats-new') }}" class="menu-item"> WHAT'S NEW</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <div class="search-wrapper">
                <button class="action-btn" id="search-open" type="button" style="cursor: pointer;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </div>
            
            <div id="search-overlay" class="custom-search-overlay">
                <button class="close-search" id="close-search" type="button">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
                <div class="search-form-wrapper">
                    <h2 class="search-title" style="color: white; font-family: serif; margin-bottom: 20px;">Search Our <span style="color: #C5A059;">Collection</span></h2>
                    <form action="{{ url('/search') }}" method="GET" class="search-form-container">
                        <input type="text" name="query" id="search-input" placeholder="Sarees, Jewellery..." autocomplete="off">
                        <button type="submit" class="search-btn-gold">SEARCH</button>
                    </form>
                    
                    <div class="search-suggestions" style="margin-top: 40px; text-align: center;">
                        <p style="color: rgba(255,255,255,0.6); font-size: 12px; letter-spacing: 2px;">POPULAR SEARCHES:</p>
                        <div class="tag-container" style="display: flex; gap: 10px; justify-content: center; margin-top: 15px;">
                            <a href="{{ url('/search?query=Silk') }}" style="color: #C5A059; border: 1px solid #C5A059; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 13px;">Silk Saree</a>
                            <a href="{{ url('/search?query=Choker') }}" style="color: #C5A059; border: 1px solid #C5A059; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 13px;">Choker</a>
                        </div>
                    </div>
                </div>
            </div>

            @guest
                <a href="{{ route('login') }}" class="menu-item">LOGIN</a>
                <a href="{{ route('register') }}" class="menu-item register-btn">REGISTER</a>
            @endguest

            @auth
                <div class="has-dropdown user-dropdown">
                    <a href="#" class="menu-item user-name-trigger" style="color: #C5A059; font-weight: 600;">
                        HELLO, {{ strtoupper(explode(' ', Auth::user()->name)[0]) }}
                    </a>
                    <ul class="dropdown-menu">
                        <li style="border-bottom: 1px solid #eee;">
                            <a href="{{ url('/cart') }}" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; text-decoration: none; color: #0b3d2e;">
                                <span>MY CART</span>
                                <span style="background: #C5A059; color: #fff; padding: 2px 8px; border-radius: 10px; font-size: 11px;">0</span>
                            </a>
                        </li>
                        <li><a href="{{ url('/my-orders') }}">MY ORDERS</a></li>
                        <li><a href="{{ url('/profile') }}">MY PROFILE</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">LOGOUT</a>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</header>

<style>
/* FORCE OVERRIDE CSS */
.custom-search-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(11, 61, 46, 0.98) !important; /* Deep Luxury Green */
    z-index: 99999 !important; /* Extremely high to stay on top */
    display: none; /* Initially hidden */
    align-items: center;
    justify-content: center;
}

.search-form-container {
    display: flex;
    border-bottom: 2px solid #C5A059;
    width: 100%;
}

.search-form-container input {
    background: transparent !important;
    border: none !important;
    color: white !important;
    font-size: 24px !important;
    padding: 15px !important;
    width: 100%;
    outline: none !important;
}

.search-btn-gold {
    background: #C5A059 !important;
    color: white !important;
    border: none !important;
    padding: 0 30px !important;
    cursor: pointer !important;
}

.close-search {
    position: absolute !important;
    top: 30px !important;
    right: 30px !important;
    background: none !important;
    border: none !important;
    color: #C5A059 !important;
    cursor: pointer !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const openBtn = document.getElementById('search-open');
    const closeBtn = document.getElementById('close-search');
    const overlay = document.getElementById('search-overlay');
    const inputField = document.getElementById('search-input');

    if (openBtn && overlay) {
        openBtn.onclick = function(e) {
            e.preventDefault();
            console.log("Search Opening..."); // Debugging ke liye
            overlay.style.setProperty('display', 'flex', 'important');
            document.body.style.overflow = 'hidden';
            setTimeout(() => inputField.focus(), 200);
        };
    }

    if (closeBtn) {
        closeBtn.onclick = function() {
            overlay.style.setProperty('display', 'none', 'important');
            document.body.style.overflow = 'auto';
        };
    }

    window.onclick = function(event) {
        if (event.target == overlay) {
            overlay.style.setProperty('display', 'none', 'important');
            document.body.style.overflow = 'auto';
        }
    };
});
</script>