<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exquisite Sarees | Trinaari Fashions</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Saree Page Specific Styles */
        .saree-hero { background: #fdfbf8; padding: 100px 20px 60px; text-align: center; border-bottom: 1px solid #eee; }
        .hero-tag { color: #C5A059; letter-spacing: 4px; text-transform: uppercase; font-size: 0.8rem; font-weight: 600; }
        .saree-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #073327; margin: 15px 0; }
        .saree-hero h1 span { font-style: italic; font-weight: 400; }
        
        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 40px; 
            padding: 60px 20px; 
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-card { background: #fff; transition: 0.4s; position: relative; border: 1px solid #f0f0f0; }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        
        .img-box { position: relative; height: 450px; overflow: hidden; background: #f9f9f9; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; }
        
        .wish-link { position: absolute; top: 15px; right: 15px; font-size: 1.5rem; text-shadow: 0 0 5px rgba(0,0,0,0.3); z-index: 5; text-decoration: none;}
        .wish-link, .wish-link:hover, .wish-link:visited { color: #fff; }

        .product-meta { padding: 25px 15px; text-align: center; }
        .category { color: #888; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 2px; margin-bottom: 8px; }
        .product-meta h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #333; margin-bottom: 10px; height: 3.2em; overflow: hidden; }
        .price { color: #C5A059; font-weight: 600; font-size: 1.1rem; }
        
        .add-to-cart-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            width: 100%;
            padding: 12px 0;
            background: #073327;
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .add-to-cart-link:hover { background: #C5A059; color: #fff; }
    </style>
</head>
<body>

    @include('layouts.header')

    <header class="saree-hero">
        <span class="hero-tag">Six Yards of Grace</span>
        <h1>The Saree <span>Edit</span></h1>
        <p>From Banarasi weaves to modern drapes, find your perfect silhouette.</p>
    </header>

    <div class="container">
        <div class="product-grid">
            
            @forelse($sarees as $saree)
                @php 
                    $name = $saree->{'COL 2'} ?? 'Unknown Saree';
                    $price = $saree->{'COL 4'} ?? 'Call for Price';
                    $image = $saree->{'COL 6'}; 
                    $category = $saree->{'COL 11'} ?? 'Heritage Collection';
                    $sareeId = $saree->id ?? 0;
                @endphp

                {{-- Image check aur "Product Name" check dono lagaya hai placeholder hatane ke liye --}}
                @if($image && $name != 'Product Name')
                <div class="product-card">
                    <div class="img-box">
                        {{-- Login Redirect for Wishlist --}}
                        <a href="{{ auth()->check() ? route('wishlist.add', $sareeId) : route('login') }}" class="wish-link">
                           <span class="wish-icon">♡</span>
                        </a>
                        <img src="{{ asset('images/sarees/' . $image) }}" alt="{{ $name }}">
                    </div>
                    <div class="product-meta">
                        <p class="category">{{ $category }}</p>
                        <h3>{{ $name }}</h3>
                        <p class="price">₹ {{ is_numeric($price) ? number_format($price) : $price }}</p>
                        
                        {{-- Login Redirect for Cart --}}
                        <a href="{{ auth()->check() ? route('cart.add', $sareeId) : route('login') }}" class="add-to-cart-link">
                           ADD TO BAG
                        </a>
                    </div>
                </div>
                @endif
            @empty
                <div style="grid-column: span 3; text-align: center; padding: 100px;">
                    <p style="color: #888;">No sarees found in the collection at the moment.</p>
                </div>
            @endforelse

        </div>
    </div>

    @include('layouts.footer')

</body>
</html>