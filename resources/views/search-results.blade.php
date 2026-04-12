<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --dark-green: #003d2b; --gold: #c5a059; }
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; }
        
        /* Navbar ke neeche space aur clean look */
        .search-wrapper-main { padding-top: 140px; min-height: 80vh; padding-bottom: 80px; }
        
        /* Search Header - Fixed Spacing without inline-bar */
        .search-header { 
            text-align: center; 
            padding: 60px 0; 
            background-color: #fdfbf8; 
            margin-bottom: 60px; 
            border-bottom: 1px solid #f2f2f2;
        }
        .search-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 3rem; color: var(--dark-green); margin: 0; text-transform: uppercase; letter-spacing: 3px; }
        .query-text { color: var(--gold); font-style: italic; }

        /* Grid System */
        .results-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 40px 25px; 
            max-width: 1240px; 
            margin: 0 auto; 
            padding: 0 20px;
        }

        .p-card { text-decoration: none; color: inherit; display: block; transition: 0.3s; }
        .img-box { position: relative; width: 100%; aspect-ratio: 3 / 4; overflow: hidden; background: #f4f4f4; border-radius: 2px; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
        .p-card:hover img { transform: scale(1.05); }

        .p-details { padding: 15px 0; text-align: center; }
        .p-cat-tag { font-size: 9px; letter-spacing: 2px; color: var(--gold); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 5px; }
        .p-title-lux { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: var(--dark-green); margin: 0 0 5px 0; font-weight: 600; }
        .p-price-lux { font-size: 14px; color: #333; font-weight: 700; }

        @media (max-width: 1024px) { .results-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { 
            .search-wrapper-main { padding-top: 100px; }
            .results-grid { grid-template-columns: repeat(2, 1fr); gap: 20px 15px; } 
            .search-header { padding: 40px 0; }
            .search-header h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="search-wrapper-main">
        <header class="search-header">
            <span style="font-size: 10px; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 10px;">Boutique Search</span>
            <h1>Results for: <span class="query-text">"{{ $query }}"</span></h1>
        </header>

        <main class="results-grid">
            @forelse($results as $product)
                @php
                    $isSaree = isset($product->{'COL 1'});
                    
                    $p_id    = $isSaree ? $product->{'COL 1'} : ($product->ID ?? $product->id);
                    $p_name  = $isSaree ? $product->{'COL 2'} : ($product->Product_Name ?? $product->name);
                    $p_price = $isSaree ? $product->{'COL 4'} : ($product->Selling_Price ?? $product->price);
                    $p_img   = trim($isSaree ? $product->{'COL 6'} : ($product->Image_URL ?? $product->image));
                    $p_folder = $isSaree ? 'Sarees' : 'Jewelleries';
                    $p_cat   = $isSaree ? 'Saree' : 'Jewellery';
                @endphp

                <a href="{{ route('product.show', $p_id) }}" class="p-card">
                    <div class="img-box">
                        <img src="{{ asset('images/' . $p_folder . '/' . $p_img) }}" 
                             onerror="this.src='{{ asset('images/slide.1.webp') }}'" 
                             alt="{{ $p_name }}">
                    </div>
                    <div class="p-details">
                        <span class="p-cat-tag">{{ $p_cat }}</span>
                        <h3 class="p-title-lux">{{ $p_name }}</h3>
                        <span class="p-price-lux">₹{{ is_numeric($p_price) ? number_format((float)$p_price) : $p_price }}</span>
                    </div>
                </a>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 100px 0;">
                    <i class="fa-regular fa-face-frown" style="font-size: 3rem; color: #eee; margin-bottom: 20px;"></i>
                    <p style="color: #888; font-style: italic; margin-bottom: 25px; font-size: 1.1rem;">We couldn't find any masterpieces matching "{{ $query }}".</p>
                    <a href="{{ url('/') }}" style="color: var(--dark-green); font-weight: 700; text-decoration: none; border: 1px solid var(--dark-green); padding: 12px 30px; font-size: 0.8rem; letter-spacing: 2px;">CONTINUE EXPLORING</a>
                </div>
            @endforelse
        </main>
    </div>

    @include('layouts.footer')
</body>
</html>