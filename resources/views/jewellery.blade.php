<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jewellery Collection | Trinaari Fashions</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #073327; --gold: #C5A059; }
        body { font-family: 'Montserrat', sans-serif; background: #fff; margin: 0; }
        
        .jewellery-hero { background: #fdfbf8; padding: 150px 20px 80px; text-align: center; border-bottom: 1px solid #eee; }
        .hero-tag { color: var(--gold); letter-spacing: 4px; text-transform: uppercase; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 10px; }
        .jewellery-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: var(--primary); margin: 0; }
        .jewellery-hero p { color: #666; font-style: italic; margin-top: 10px; }

        .jewellery-grid { 
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 30px; padding: 60px 5%; max-width: 1400px; margin: 0 auto; 
        }
        
        .jewellery-card { background: #fff; transition: 0.4s; border: 1px solid #f2f2f2; display: flex; flex-direction: column; position: relative; }
        .jewellery-card:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.06); }
        
        .img-box { height: 380px; overflow: hidden; background: #f9f9f9; position: relative; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
        .jewellery-card:hover .img-box img { transform: scale(1.1); }

        /* Wishlist Icon on Card */
        .wishlist-icon { position: absolute; top: 15px; right: 15px; z-index: 10; background: white; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); color: var(--primary); text-decoration: none; transition: 0.3s; }
        .wishlist-icon:hover { background: var(--gold); color: white; }

        .jewellery-info { padding: 25px 15px; text-align: center; flex-grow: 1; }
        .category-tag { font-size: 10px; letter-spacing: 2px; color: var(--gold); text-transform: uppercase; font-weight: 700; margin-bottom: 10px; display: block; }
        .jewellery-info h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 12px; height: 2.4em; overflow: hidden; color: var(--primary); line-height: 1.2; font-weight: 600; }
        .price { font-size: 1.1rem; font-weight: 600; color: #333; margin-bottom: 20px; font-family: 'Montserrat', sans-serif; }
        
        .btn-add { 
            background: var(--primary); color: #fff; border: none; padding: 15px; width: 100%; 
            font-weight: 600; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; 
            transition: 0.3s; font-size: 0.8rem; display: block; text-decoration: none;
        }
        .btn-add:hover { background: var(--gold); }

        #popup-toast {
            position: fixed; top: -100px; left: 50%; transform: translateX(-50%);
            background: var(--primary); color: var(--gold); padding: 18px 45px; z-index: 10000; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.2); font-weight: 600; transition: 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            border: 1px solid var(--gold); text-transform: uppercase; letter-spacing: 1px;
        }
        #popup-toast.show { top: 40px; }
    </style>
</head>
<body>

    @include('layouts.header')

    <header class="jewellery-hero">
        <span class="hero-tag">Trinaari Fine Jewels</span>
        <h1>Exquisite Collection</h1>
        <p>A symphony of heritage and contemporary elegance.</p>
    </header>

    <div id="popup-toast">✨ <span id="toast-message"></span></div>

    <div class="jewellery-grid">
        @forelse($jewelleries as $item)
            @php
                // Mapping according to your actual DB columns
                $id        = $item->ID;        
                $title     = $item->Product_Name;       
                $price     = $item->Selling_Price;        
                $imageName = trim($item->Image_URL);
                $category  = $item->product_type ?? 'Jewellery';    
            @endphp

            {{-- Filter out any empty rows or header rows --}}
            @if(!empty($title) && !in_array(trim($title), ['Product Name', 'Title']))
                <div class="jewellery-card">
                    {{-- Quick Wishlist Access --}}
                    <a href="{{ url('/wishlist/add/' . $id) }}" class="wishlist-icon" title="Add to Wishlist">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l8.78-8.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </a>

                    <div class="img-box">
                        <a href="{{ route('product.show', $id) }}">
                            <img src="{{ asset('images/Jewelleries/' . $imageName) }}" 
                                 onerror="this.src='https://placehold.co/400x500/fdfbf8/073327?text=Trinaari+Exclusive'" 
                                 alt="{{ $title }}">
                        </a>
                    </div>
                    
                    <div class="jewellery-info">
                        <div>
                            <span class="category-tag">{{ $category }}</span>
                            <h3>{{ $title }}</h3>
                        </div>

                        <div>
                            <div class="price">
                                ₹ {{ number_format((float)$price) }}
                            </div>
                            
                            <a href="{{ route('cart.add', $id) }}" class="btn-add">
                                ADD TO BAG
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 100px;">
                <p style="color: #888; font-style: italic; font-family: 'Cormorant Garamond', serif; font-size: 1.5rem;">
                    The collection is currently being curated. Please check back soon.
                </p>
            </div>
        @endforelse
    </div>

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('popup-toast');
            const messageSpan = document.getElementById('toast-message');

            function triggerToast(msg) {
                messageSpan.innerText = msg;
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 3500);
            }

            @if(session('success')) triggerToast("{{ session('success') }}"); @endif
            @if(session('info')) triggerToast("{{ session('info') }}"); @endif
            @if(session('error')) triggerToast("{{ session('error') }}"); @endif
        });
    </script>
</body>
</html>