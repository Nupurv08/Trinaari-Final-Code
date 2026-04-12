<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --dark-green: #003d2b; --gold: #c5a059; }
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; }
        
        .category-wrapper { padding-top: 140px; min-height: 80vh; }
        .category-header { text-align: center; padding: 40px 0; background-color: #fdfbf8; margin-bottom: 40px; }
        .breadcrumb { font-size: 11px; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; margin-bottom: 10px; display: block; }
        .category-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 3rem; color: var(--dark-green); margin: 0; }

        .product-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 40px 25px; 
            max-width: 1240px; 
            margin: 0 auto; 
            padding: 0 20px;
        }

        .product-card { text-decoration: none; color: inherit; display: block; transition: 0.3s; }
        .img-container { position: relative; width: 100%; aspect-ratio: 3 / 4; overflow: hidden; background: #f4f4f4; border-radius: 2px; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
        .product-card:hover img { transform: scale(1.05); }

        .product-details { padding: 15px 0; }
        .p-brand { font-size: 9px; letter-spacing: 1px; color: #999; text-transform: uppercase; margin-bottom: 5px; display: block; }
        .p-title { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: var(--dark-green); margin: 0 0 5px 0; font-weight: 600; }
        .p-price-val { font-size: 14px; color: #333; font-weight: 500; }

        /* --- FINAL CLEAN PAGINATION FIX --- */
        .pagination-nav { margin: 80px auto; display: flex; justify-content: center; }
        
        /* Force hide the messy default containers */
        .pagination-nav nav > div:first-child { display: none !important; }
        .pagination-nav nav > div:last-child { 
            box-shadow: none !important; 
            border: none !important; 
            background: transparent !important; 
            display: flex !important;
            justify-content: center !important;
        }

        /* Styling each page box */
        .pagination-nav nav a, 
        .pagination-nav nav span[aria-current="page"] span,
        .pagination-nav nav span[aria-disabled="true"] span {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-width: 45px !important;
            height: 45px !important;
            margin: 0 5px !important;
            padding: 0 !important;
            border: 1px solid #ddd !important;
            background-color: #fff !important;
            color: var(--dark-green) !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: 0.3s !important;
            border-radius: 0px !important; /* Square for premium feel */
        }

        /* Hover & Active States */
        .pagination-nav nav a:hover { border-color: var(--gold) !important; color: var(--gold) !important; }
        
        .pagination-nav nav span[aria-current="page"] span {
            background-color: var(--dark-green) !important;
            color: #fff !important;
            border-color: var(--dark-green) !important;
        }

        /* SVG arrows sizing */
        .pagination-nav svg { width: 16px !important; height: 16px !important; }

        @media (max-width: 1024px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) { 
            .category-wrapper { padding-top: 100px; }
            .product-grid { grid-template-columns: repeat(2, 1fr); gap: 20px 15px; } 
            .category-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="category-wrapper">
        <header class="category-header">
            <span class="breadcrumb">Trinaari Boutique</span>
            <h1>{{ $title }}</h1>
        </header>

        <main class="product-grid">
            @forelse($products as $item)
                @php
                    $isSaree = isset($item->{'COL 1'});
                    $p_id = $isSaree ? $item->{'COL 1'} : $item->ID;
                    $p_name = $isSaree ? $item->{'COL 2'} : $item->Product_Name;
                    $p_price = $isSaree ? $item->{'COL 4'} : $item->Selling_Price;
                    $p_img = trim($isSaree ? $item->{'COL 6'} : $item->Image_URL);
                    $p_folder = $isSaree ? 'Sarees' : 'Jewelleries';
                @endphp

                <a href="{{ route('product.show', $p_id) }}" class="product-card">
                    <div class="img-container">
                        <img src="{{ asset('images/' . $p_folder . '/' . $p_img) }}" 
                             onerror="this.src='{{ asset('images/slide.1.webp') }}'" 
                             alt="{{ $p_name }}">
                    </div>
                    <div class="product-details">
                        <span class="p-brand">Heritage Collection</span>
                        <h3 class="p-title">{{ $p_name }}</h3>
                        <span class="p-price-val">₹{{ is_numeric($p_price) ? number_format((float)$p_price) : $p_price }}</span>
                    </div>
                </a>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 80px 0;">
                    <p class="text-muted">New masterpieces arriving soon... ✨</p>
                </div>
            @endforelse
        </main>

        <div class="pagination-nav">
            {{ $products->links() }}
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>