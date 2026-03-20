<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exquisite Sarees | Trinaari Fashions</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Saree Page Styles */
        .saree-hero { background: #fdfbf8; padding: 100px 20px 60px; text-align: center; border-bottom: 1px solid #eee; }
        .hero-tag { color: #C5A059; letter-spacing: 4px; text-transform: uppercase; font-size: 0.8rem; font-weight: 600; }
        .saree-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #073327; margin: 15px 0; }
        
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 40px; padding: 60px 20px; max-width: 1200px; margin: 0 auto;
        }

        .product-card { background: #fff; transition: 0.4s; position: relative; border: 1px solid #f0f0f0; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        
        .img-box { position: relative; height: 450px; overflow: hidden; background: #f9f9f9; cursor: pointer; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .img-box:hover img { transform: scale(1.05); }
        
        .wish-link { position: absolute; top: 15px; right: 15px; font-size: 1.5rem; text-shadow: 0 0 5px rgba(0,0,0,0.3); z-index: 5; text-decoration: none;}
        .wish-link, .wish-link:hover, .wish-link:visited { color: #fff; }

        .product-meta { padding: 25px 15px; text-align: center; }
        .category { color: #888; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 2px; margin-bottom: 8px; }
        .product-meta h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #333; margin-bottom: 10px; height: 3.2em; overflow: hidden; }
        .price { color: #C5A059; font-weight: 600; font-size: 1.1rem; }
        
        .add-to-cart-link {
            display: block; text-align: center; margin-top: 20px; width: 100%; padding: 12px 0;
            background: #073327; color: #fff; text-decoration: none; text-transform: uppercase;
            letter-spacing: 2px; font-size: 0.9rem; border: none; cursor: pointer; transition: 0.3s;
        }
        .add-to-cart-link:hover { background: #C5A059; color: #fff; }

        /* --- POPUP TOAST STYLING --- */
        #popup-toast {
            position: fixed;
            bottom: -100px; 
            left: 50%;
            transform: translateX(-50%);
            background: #073327;
            color: #C5A059;
            padding: 16px 40px;
            border-radius: 50px;
            z-index: 10000;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            border: 1px solid #C5A059;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }
        #popup-toast.show {
            bottom: 40px; 
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <header class="saree-hero">
        <span class="hero-tag">Six Yards of Grace</span>
        <h1>Our Sarees Collection</h1>
        <p>From Banarasi weaves to modern drapes, find your perfect silhouette.</p>
    </header>

    <div class="container">
        <div id="popup-toast">
            <span id="toast-message"></span> ✨
        </div>

        <div class="product-grid">
            @forelse($sarees as $saree)
                @php 
                    $sareeId = $saree->{'COL 1'} ?? 0;
                    $name = $saree->{'COL 2'} ?? 'Unknown Saree';
                    $price = $saree->{'COL 4'} ?? 'Price on Request';
                    $image = $saree->{'COL 6'}; 
                    $category = $saree->{'COL 11'} ?? 'Heritage Collection';
                @endphp

                @if($image && trim($name) !== 'Product Name' && trim($name) !== '')
                <div class="product-card">
                    <div class="img-box">
                        {{-- Click for Details --}}
                        <a href="{{ route('product.show', $sareeId) }}">
                            <img src="{{ asset('images/sarees/' . $image) }}" alt="{{ $name }}">
                        </a>
                        
                        {{-- Wishlist Icon --}}
                        <a href="{{ auth()->check() ? route('wishlist.add', $sareeId) : route('login') }}" class="wish-link">
                           <span class="wish-icon">♡</span>
                        </a>
                    </div>
                    <div class="product-meta">
                        <p class="category">{{ $category }}</p>
                        <h3>{{ $name }}</h3>
                        <p class="price">₹ {{ is_numeric($price) ? number_format($price) : $price }}</p>
                        
                        <a href="{{ auth()->check() ? route('cart.add', $sareeId) : route('login') }}" class="add-to-cart-link">
                           ADD TO BAG
                        </a>
                    </div>
                </div>
                @endif
            @empty
                <div style="grid-column: span 3; text-align: center; padding: 100px;">
                    <p style="color: #888;">No sarees found.</p>
                </div>
            @endforelse
        </div>
    </div>

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('popup-toast');
            const messageSpan = document.getElementById('toast-message');

            function triggerToast(msg) {
                messageSpan.innerText = msg;
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }

            // Check for Laravel Session Messages
            @if(session('success'))
                triggerToast("{{ session('success') }}");
            @endif

            @if(session('info'))
                triggerToast("{{ session('info') }}");
            @endif
            
            @if(session('error'))
                triggerToast("{{ session('error') }}");
            @endif
        });
    </script>
</body>
</html>