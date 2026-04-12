<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | Trinaari Fashions</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #073327; --gold: #C5A059; }
        body { font-family: 'Montserrat', sans-serif; background: #fff; margin: 0; }
        
        .wishlist-container { max-width: 1100px; margin: 150px auto 80px; padding: 0 20px; min-height: 60vh; }
        .wishlist-header { text-align: center; margin-bottom: 60px; }
        .wishlist-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: var(--primary); margin: 0; font-weight: 600; }
        .wishlist-header h1 span { color: var(--gold); font-style: italic; }

        .wishlist-table { width: 100%; border-collapse: collapse; background: #fff; }
        .wishlist-table th { background: #fdfbf8; padding: 20px; text-align: left; border-bottom: 1px solid #eee; font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; color: #888; }
        .wishlist-table td { padding: 30px 20px; border-bottom: 1px solid #f9f9f9; vertical-align: middle; }

        .product-info { display: flex; align-items: center; gap: 25px; }
        
        .wishlist-img-link { display: block; overflow: hidden; }
        .product-info img { width: 100px; height: 130px; object-fit: cover; border: 1px solid #f0f0f0; transition: 0.4s; display: block; }
        .product-info img:hover { transform: scale(1.05); }
        
        .product-details h4 { margin: 0 0 8px 0; font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; color: var(--primary); }
        .product-details a { text-decoration: none; }
        .product-details small { color: var(--gold); text-transform: uppercase; letter-spacing: 1px; font-weight: 700; font-size: 0.65rem; }
        
        .price { color: #333; font-weight: 600; font-size: 1.2rem; font-family: 'Cormorant Garamond', serif; }
        
        .action-btns { display: flex; align-items: center; gap: 30px; }
        .btn-remove { color: #999; text-decoration: none; font-size: 0.7rem; letter-spacing: 1px; transition: 0.3s; background: none; border: none; cursor: pointer; text-transform: uppercase; padding: 0; border-bottom: 1px solid transparent; }
        .btn-remove:hover { color: #d9534f; border-bottom: 1px solid #d9534f; }
        
        .btn-add-cart-submit { 
            background: var(--primary); color: white; padding: 15px 35px; 
            border: none; outline: none; cursor: pointer;
            font-size: 0.75rem; letter-spacing: 2px;
            font-weight: 600; text-transform: uppercase; transition: 0.3s;
            font-family: 'Montserrat', sans-serif;
        }
        .btn-add-cart-submit:hover { background: var(--gold); box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2); }

        .empty-wishlist { text-align: center; padding: 100px 0; border: 1px dashed #eee; background: #fafafa; }
        .empty-wishlist p { color: #888; margin-bottom: 35px; font-size: 1.2rem; font-style: italic; font-family: 'Cormorant Garamond', serif; }
        .shop-now-btn { 
            display: inline-block; padding: 20px 50px; background: var(--primary); color: #fff; 
            text-decoration: none; letter-spacing: 2px; font-weight: 600; font-size: 0.8rem; transition: 0.3s;
        }
        .shop-now-btn:hover { background: var(--gold); }

        #wishlist-toast { position: fixed; top: -100px; left: 50%; transform: translateX(-50%); background: var(--primary); color: var(--gold); padding: 18px 40px; z-index: 9999; transition: 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275); font-weight: 600; border: 1px solid var(--gold); text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        #wishlist-toast.show { top: 40px; }
        /* Desktop Table Styles */
    .wishlist-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
    .wishlist-table th { background: #fdfbf8; padding: 20px; text-align: left; color: #888; font-size: 0.75rem; letter-spacing: 2px; }
    
    /* Mobile Card Layout (Hidden by default) */
    .wishlist-mobile-list { display: none; }

    /* --- RESPONSIVE FIX --- */
    @media (max-width: 768px) {
        .wishlist-container { margin-top: 80px; }
        .wishlist-header h1 { font-size: 2rem; }
        .desktop-wishlist { display: none; } /* Table hide kardi */
        .mobile-wishlist { display: block; } /* Card show kardiye */

        .wishlist-card {
            display: flex; gap: 15px; background: #fff; border: 1px solid #eee;
            padding: 12px; margin-bottom: 15px; border-radius: 8px; align-items: center;
        }
        .wish-img { width: 90px; height: 120px; object-fit: cover; border-radius: 4px; }
        .wish-info { flex: 1; }
        .wish-info h4 { margin: 0; font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #073327; }
        .price { color: #333; font-weight: 600; margin: 5px 0; }
        
        .wish-btns { display: flex; flex-direction: column; gap: 8px; margin-top: 10px; }
        .mobile-bag-btn { background: #073327; color: #fff; border: none; padding: 8px; font-size: 0.7rem; font-weight: 600; cursor: pointer; }
        .mobile-remove-btn { background: none; border: none; color: #d9534f; font-size: 0.65rem; text-decoration: underline; padding: 0; text-align: left; }
    }
    </style>
</head>
<body>

    @include('layouts.header')

    <div id="wishlist-toast">✨ <span id="toast-text"></span></div>

    <div class="wishlist-container">
        <div class="wishlist-header">
            <h1>Curated <span>Wishlist</span></h1>
        </div>

        {{-- FIXED: Logic to prioritize controller data over session --}}
        @php 
            $displayWishlist = (isset($wishlist) && count($wishlist) > 0) ? $wishlist : session('wishlist', []); 
        @endphp

        @if(count($displayWishlist) > 0)
            <table class="wishlist-table">
                <thead>
                    <tr>
                        <th>Selection</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($displayWishlist as $uniqueKey => $details)
                        @php
                            // Consistent folder naming and path
                            $fName = ucfirst(strtolower($details['folder'] ?? 'Sarees'));
                            $imagePath = asset('images/' . $fName . '/' . $details['image']);
                            // In case of database, product_id is inside details, for session it might be the key
                            $prodId = $details['product_id'] ?? $details['id'] ?? $uniqueKey;
                        @endphp
                        <tr>
                            <td>
                                <div class="product-info">
                                    <a href="{{ route('product.show', $prodId) }}" class="wishlist-img-link">
                                        <img src="{{ $imagePath }}" 
                                             onerror="this.src='{{ asset('images/2slide.webp') }}'" 
                                             alt="{{ $details['name'] }}">
                                    </a>
                                    <div class="product-details">
                                        <a href="{{ route('product.show', $prodId) }}">
                                            <h4>{{ $details['name'] }}</h4>
                                        </a>
                                        <small>{{ $details['category'] ?? 'Heritage Collection' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="price">
                                    ₹ {{ number_format((float)$details['price']) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <form action="{{ route('cart.add', $prodId) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="type" value="{{ strtolower($fName) }}">
                                        <button type="submit" class="btn-add-cart-submit">MOVE TO BAG</button>
                                    </form>
                                    
                                    <form action="{{ route('wishlist.remove') }}" method="POST" style="margin:0;">
                                        @csrf
                                        {{-- uniqueKey is database ID when logged in, or session key when guest --}}
                                        <input type="hidden" name="id" value="{{ $uniqueKey }}">
                                        <button type="submit" class="btn-remove">REMOVE</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-wishlist">
                <p>Your wishlist is currently awaiting your favorite pieces.</p>
                <a href="{{ route('home') }}" class="shop-now-btn">BROWSE NEW ARRIVALS</a>
            </div>
        @endif
    </div>

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('wishlist-toast');
            const toastText = document.getElementById('toast-text');
            
            function notify(msg) {
                if(!msg) return;
                toastText.innerText = msg;
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 3500);
            }
            
            @if(session('success')) notify("{{ session('success') }}"); @endif
            @if(session('info')) notify("{{ session('info') }}"); @endif
            @if(session('error')) notify("{{ session('error') }}"); @endif
        });
    </script>

</body>
</html>