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
        
        /* Image clickable link container */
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
        
        .btn-add-cart { 
            background: var(--primary); color: white; padding: 15px 35px; 
            text-decoration: none; font-size: 0.75rem; letter-spacing: 2px;
            font-weight: 600; text-transform: uppercase; transition: 0.3s;
            border-radius: 0;
        }
        .btn-add-cart:hover { background: var(--gold); box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2); }

        .empty-wishlist { text-align: center; padding: 100px 0; border: 1px dashed #eee; background: #fafafa; }
        .empty-wishlist p { color: #888; margin-bottom: 35px; font-size: 1.2rem; font-style: italic; font-family: 'Cormorant Garamond', serif; }
        .shop-now-btn { 
            display: inline-block; padding: 20px 50px; background: var(--primary); color: #fff; 
            text-decoration: none; letter-spacing: 2px; font-weight: 600; font-size: 0.8rem; transition: 0.3s;
        }
        .shop-now-btn:hover { background: var(--gold); }

        #wishlist-toast { position: fixed; top: -100px; left: 50%; transform: translateX(-50%); background: var(--primary); color: var(--gold); padding: 18px 40px; z-index: 9999; transition: 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275); font-weight: 600; border: 1px solid var(--gold); text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        #wishlist-toast.show { top: 40px; }
    </style>
</head>
<body>

    @include('layouts.header')

    <div id="wishlist-toast">✨ <span id="toast-text"></span></div>

    <div class="wishlist-container">
        <div class="wishlist-header">
            <h1>Curated <span>Wishlist</span></h1>
        </div>

        @php $wishlist = session('wishlist', []); @endphp

        @if(count($wishlist) > 0)
            <table class="wishlist-table">
                <thead>
                    <tr>
                        <th>Selection</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wishlist as $id => $details)
                        @php
                            // Check if folder is stored in session, otherwise fallback to ID detection
                            $folder = $details['folder'] ?? (str_starts_with($id, 'J') ? 'jewelleries' : 'sarees');
                            $imagePath = asset('images/' . $folder . '/' . $details['image']);
                        @endphp
                        <tr>
                            <td>
                                <div class="product-info">
                                    {{-- Image is now clickable and routes to product details --}}
                                    <a href="{{ route('product.show', $id) }}" class="wishlist-img-link">
                                        <img src="{{ $imagePath }}" 
                                             onerror="this.src='{{ asset('images/2slide.webp') }}'" 
                                             alt="{{ $details['name'] }}">
                                    </a>
                                    <div class="product-details">
                                        <a href="{{ route('product.show', $id) }}">
                                            <h4>{{ $details['name'] }}</h4>
                                        </a>
                                        <small>{{ (strtolower($folder) == 'jewelleries') ? 'Fine Jewellery' : 'Heritage Saree' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="price">
                                    ₹ {{ is_numeric($details['price']) ? number_format($details['price']) : $details['price'] }}
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('cart.add', $id) }}" class="btn-add-cart">MOVE TO BAG</a>
                                    
                                    <form action="{{ route('wishlist.remove') }}" method="POST" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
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
        });
    </script>

</body>
</html>