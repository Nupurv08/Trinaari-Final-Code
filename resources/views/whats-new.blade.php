<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What's New | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --dark-green: #003d2b; --gold: #c5a059; }
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; }
        
        .whats-new-wrapper { padding-top: 140px; min-height: 80vh; }
        .section-header { text-align: center; padding: 40px 0; background-color: #fdfbf8; margin-bottom: 40px; }
        .breadcrumb { font-size: 11px; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; margin-bottom: 10px; display: block; }
        .section-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 3rem; color: var(--dark-green); margin: 0; text-transform: uppercase; letter-spacing: 4px; }

        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 40px 25px; 
            max-width: 1240px; 
            margin: 0 auto; 
            padding: 0 20px 80px;
        }

        .product-card { text-decoration: none; color: inherit; display: block; transition: 0.3s; position: relative; }
        .badge-new { position: absolute; top: 15px; left: 15px; background: var(--dark-green); color: #fff; padding: 5px 12px; font-size: 10px; font-weight: 600; z-index: 5; letter-spacing: 1px; }

        .img-container { position: relative; width: 100%; aspect-ratio: 3 / 4; overflow: hidden; background: #f4f4f4; border-radius: 2px; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
        .product-card:hover img { transform: scale(1.05); }

        .product-details { padding: 15px 0; text-align: center; }
        .p-title { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: var(--dark-green); margin: 0 0 5px 0; font-weight: 600; }
        .p-price { font-size: 14px; color: #333; font-weight: 500; }

        @media (max-width: 1024px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { 
            .whats-new-wrapper { padding-top: 100px; }
            .product-grid { grid-template-columns: repeat(2, 1fr); gap: 20px 15px; } 
            .section-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="whats-new-wrapper">
        <header class="section-header">
            <span class="breadcrumb">Latest Collection</span>
            <h1>What's <span style="color: var(--gold);">New</span></h1>
        </header>

        <main class="product-grid">
            {{-- Variable name matches controller: $whats_new --}}
            @forelse($whats_new as $product)
                @php
                    $isSaree = isset($product->{'COL 1'});
                    $p_id    = $isSaree ? $product->{'COL 1'} : ($product->ID ?? $product->id);
                    $p_name  = $isSaree ? $product->{'COL 2'} : ($product->Product_Name ?? $product->name);
                    $p_price = $isSaree ? $product->{'COL 4'} : ($product->Selling_Price ?? $product->price);
                    $p_img   = trim($isSaree ? $product->{'COL 6'} : ($product->Image_URL ?? $product->image));
                    $p_folder = $isSaree ? 'Sarees' : 'Jewelleries';
                @endphp

                <a href="{{ route('product.show', $p_id) }}" class="product-card">
                    <span class="badge-new">NEW</span>
                    <div class="img-container">
                        <img src="{{ asset('images/'.$p_folder.'/'.$p_img) }}" 
                             onerror="this.src='{{ asset('images/slide.1.webp') }}'" 
                             alt="{{ $p_name }}">
                    </div>
                    <div class="product-details">
                        <h3 class="p-title">{{ $p_name }}</h3>
                        <span class="p-price">₹{{ is_numeric($p_price) ? number_format((float)$p_price) : $p_price }}</span>
                    </div>
                </a>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 80px 0;">
                    <p class="text-muted">Currently curating our newest masterpieces... ✨</p>
                </div>
            @endforelse
        </main>
    </div>

    @include('layouts.footer')
</body>
</html>