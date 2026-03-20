<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @php
        $isSaree = isset($product->{'COL 1'});
        
        if ($isSaree) {
            $id          = $product->{'COL 1'};
            $name        = $product->{'COL 2'} ?? 'Trinaari Saree';
            $price       = $product->{'COL 4'} ?? 0;
            $imageName   = trim($product->{'COL 6'} ?? 'default.webp'); 
            $material    = $product->{'COL 16'} ?? 'Premium Fabric';
            $size        = $product->{'COL 12'} ?? '5.5m + 0.8m blouse';
            $description = $product->{'COL 14'} ?? $product->{'COL 13'} ?? 'A timeless masterpiece handcrafted with precision.';
            $folder      = 'sarees';
        } else {
            $id          = $product->id ?? 0;
            $name        = $product->name ?? 'Trinaari Jewellery';
            $price       = $product->price ?? 0;
            $imageName   = trim($product->image ?? 'default.webp');
            $material    = $product->material ?? 'Fine Craftsmanship';
            $size        = $product->size ?? 'Adjustable';
            $description = $product->description ?? 'Exquisite jewellery piece from Trinaari.';
            $folder      = 'jewelleries';
        }
    @endphp

    <title>{{ $name }} | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        
        /* Fixed Header spacing */
        .main-wrapper { max-width: 1200px; margin: 160px auto 50px; padding: 0 40px; }
        
        /* Layout Adjustments */
        .top-section { display: flex; gap: 60px; align-items: flex-start; margin-bottom: 60px; }
        
        /* 1. Image Card Size (Decreased from 1.2 to 0.8) */
        .product-media { flex: 0.8; position: sticky; top: 160px; } 
        
        /* 2. Action Box (Increased to give more space for text) */
        .product-actions-box { flex: 1.2; padding-top: 10px; }

        .product-media img { width: 100%; height: auto; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f2f2f2; object-fit: cover; }
        
        .brand-sub { color: #b38e5d; letter-spacing: 3px; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; display: block; }
        .product-actions-box h1 { font-family: 'Cormorant Garamond', serif; font-size: 2.8rem; color: #003d2b; margin: 0 0 10px 0; line-height: 1.1; font-weight: 700; }
        .price-tag { font-size: 2rem; color: #333; margin-bottom: 30px; display: block; font-weight: 400; }
        
        /* Action Buttons */
        .btn-row { display: flex; gap: 15px; margin-top: 25px; }
        .btn-p { flex: 1; padding: 18px; text-align: center; text-decoration: none; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; font-size: 11px; transition: 0.3s; border: none; cursor: pointer; }
        .btn-dark { background: #003d2b; color: white; }
        .btn-dark:hover { background: #1a4d3e; }
        .btn-outline { border: 1px solid #003d2b; color: #003d2b; background: transparent; }
        .btn-outline:hover { background: #f9f9f9; }

        /* Trust Badges */
        .trust-box { margin-top: 40px; background: #fdfbf8; border: 1px solid #f1ece4; padding: 20px; border-radius: 4px; }
        .badge-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; text-align: center; }
        .badge-item i { color: #003d2b; font-size: 1.4rem; margin-bottom: 8px; display: block; }
        .badge-item span { font-size: 9px; font-weight: 700; color: #555; text-transform: uppercase; letter-spacing: 1px; display: block; }
        .delivery-text { margin-top: 15px; padding-top: 15px; border-top: 1px dashed #d1c8b8; text-align: center; font-size: 12px; color: #003d2b; font-weight: 600; }

        /* Specifications */
        .description-section { border-top: 1px solid #eee; padding-top: 60px; margin-top: 40px; }
        .section-title { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; color: #003d2b; margin-bottom: 30px; text-align: center; }
        .full-details-table { width: 100%; border-collapse: collapse; background: #fdfbf8; border: 1px solid #f1ece4; }
        .full-details-table td { padding: 20px; border: 1px solid #f1ece4; font-size: 0.95rem; color: #444; }
        .attr-name { font-weight: 600; color: #003d2b; width: 28%; text-transform: uppercase; letter-spacing: 1.5px; font-size: 10px; background: #f9f6f0; }
        
        #popup-toast { position: fixed; bottom: -100px; left: 50%; transform: translateX(-50%); background: #003d2b; color: #fff; padding: 18px 40px; border-radius: 50px; z-index: 9999; transition: 0.5s; border: 1px solid #c5a059; box-shadow: 0 10px 30px rgba(0,0,0,0.2); font-size: 13px; }
        #popup-toast.show { bottom: 40px; }

        /* ----------------------------------------------------
           Mobile View Settings (Optimized)
           ---------------------------------------------------- */
        @media (max-width: 768px) { 
            .main-wrapper { margin-top: 120px; padding: 0 20px; }
            .top-section { flex-direction: column; gap: 30px; } 
            
            /* Mobile par image card ko full width diya hai */
            .product-media { flex: none; width: 100%; position: relative; top: 0; margin-bottom: 20px; }
            .product-actions-box { flex: none; width: 100%; }
            
            .product-actions-box h1 { font-size: 2rem; }
            .btn-row { flex-direction: column; } /* Buttons upar neeche ho jayenge */
            .badge-grid { grid-template-columns: 1fr; gap: 20px; } /* Badges vertical ho jayenge */
            
            .full-details-table td { display: block; width: 100%; box-sizing: border-box; }
            .attr-name { width: 100%; border-bottom: none; }
        }
    </style>
</head>
<body>
    @include('layouts.header')
    <div id="popup-toast"><span id="toast-message"></span> ✨</div>

    <main class="main-wrapper">
        <div class="top-section">
            <div class="product-media">
                <img src="{{ asset('images/' . $folder . '/' . $imageName) }}" onerror="this.src='{{ asset('images/2slide.webp') }}'" alt="{{ $name }}">
            </div>

            <div class="product-actions-box">
                <span class="brand-sub">Trinaari {{ $isSaree ? 'Heritage' : 'Fine Jewels' }}</span>
                <h1>{{ $name }}</h1>
                <span class="price-tag">₹ {{ is_numeric($price) ? number_format($price) : $price }}</span>

                <div class="btn-row">
                    <form action="{{ route('cart.add', $id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="type" value="{{ $isSaree ? 'saree' : 'jewellery' }}">
                        <button type="submit" class="btn-p btn-outline" style="width: 100%;">Add to Bag</button>
                    </form>
                    <button class="btn-p btn-dark" style="flex: 1;">Buy Now</button>
                </div>

                <div class="trust-box">
                    <div class="badge-grid">
                        <div class="badge-item">
                            <i class="fa-solid fa-indian-rupee-sign"></i>
                            <span>Cash on Delivery</span>
                        </div>
                        <div class="badge-item">
                            <i class="fa-solid fa-rotate-left"></i>
                            <a href="{{ route('return.policy') }}" style="color: inherit; text-decoration: underline;"><span>5 Days Return</span></a>
                        </div>
                        <div class="badge-item">
                            <i class="fa-solid fa-truck-fast"></i>
                            <span>Free Delivery</span>
                        </div>
                    </div>
                    <div class="delivery-text">
                        <i class="fa-regular fa-clock"></i> Delivered in 4-9 business days
                    </div>
                </div>
                
                <p style="margin-top: 25px; font-size: 11px; color: #888; font-style: italic;">
                    * Handcrafted excellence. Subtle variations are the hallmark of pure authenticity.
                </p>
            </div>
        </div>

        <div class="description-section">
            <h2 class="section-title">Specifications</h2>
            <table class="full-details-table">
                <tr><td class="attr-name">Fabric / Composition</td><td>{{ $material }}</td></tr>
                <tr><td class="attr-name">Description</td><td>{{ $description }}</td></tr>
                <tr><td class="attr-name">Dimensions</td><td>{{ $size }}</td></tr>
                <tr><td class="attr-name">Care Guide</td>
                    <td>{{ $isSaree ? 'Dry Clean only. Store in muslin cloth.' : 'Keep away from moisture and perfumes.' }}</td>
                </tr>
            </table>
        </div>
    </main>

    @include('layouts.footer')

    <script>
        function showT(msg) {
            const toast = document.getElementById('popup-toast');
            document.getElementById('toast-message').innerText = msg;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 4000);
        }
        @if(session('success')) showT("{{ session('success') }}"); @endif
    </script>
</body>
</html>