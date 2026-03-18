<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jewellery Collection | Trinaari Fashions</title>
    
    <style>
        body { font-family: 'Segoe UI', Roboto, Arial, sans-serif; background: #fdfdfd; margin: 0; color: #333; }
        .section-title { text-align: center; margin-top: 50px; letter-spacing: 4px; font-weight: 300; text-transform: uppercase; }
        
        .jewellery-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 30px; 
            padding: 40px 20px; 
            max-width: 1200px; 
            margin: 0 auto; 
        }

        .jewellery-card { 
            background: #fff; 
            border-radius: 8px; 
            overflow: hidden; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.04); 
            transition: all 0.3s ease; 
            text-align: center; 
            border: 1px solid #f0f0f0; 
            display: flex; 
            flex-direction: column; 
        }

        .jewellery-card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

        .jewellery-img-box { 
            width: 100%; 
            height: 320px; 
            overflow: hidden; 
            background: #f8f8f8; 
        }

        .jewellery-img-box img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.5s ease; 
        }

        .jewellery-info { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .category-tag { font-size: 11px; letter-spacing: 1.5px; color: #b8860b; text-transform: uppercase; font-weight: 600; margin-bottom: 8px; display: block; }
        .jewellery-info h3 { font-size: 1.1rem; margin: 10px 0; color: #222; font-weight: 500; line-height: 1.4; min-height: 45px; }
        .sku-text { font-size: 10px; color: #999; margin-bottom: 10px; text-transform: uppercase; }
        .jewellery-price { font-size: 1.2rem; font-weight: 700; color: #111; margin: 10px 0; }
        
        .btn-add { 
            background: #111; 
            color: #fff; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 4px; 
            cursor: pointer; 
            width: 100%; 
            font-weight: 600; 
            letter-spacing: 1px; 
            transition: 0.3s; 
            text-transform: uppercase; 
        }
        .btn-add:hover { background: #b8860b; }
        .no-data { grid-column: 1 / -1; text-align: center; padding: 80px 20px; color: #888; }
    </style>
</head>
<body>

    <h2 class="section-title">Our Collection</h2>

    <div class="jewellery-grid">
        @forelse($jewelleries as $item)
            @php
                $data = (array)$item;
                $values = array_values($data);

                // Adjusted Mapping for Webp Images and Data
                $sku       = $values[1] ?? 'N/A';
                $imageName = $values[2] ?? 'default.webp'; 
                $title     = $values[3] ?? 'Handcrafted Jewel'; 
                $price     = $values[5] ?? $values[4] ?? '0'; 
                $category  = $values[11] ?? 'Trinaari Special';
            @endphp

            <div class="jewellery-card">
                <div class="jewellery-img-box">
                    {{-- Webp image path from public/images/ --}}
                    <img src="{{ asset('images/' . $imageName) }}" 
                         onerror="this.src='https://placehold.co/400x500?text=Check+Images+Folder'" 
                         alt="{{ $title }}">
                </div>
                
                <div class="jewellery-info">
                    <div>
                        <span class="category-tag">{{ $category }}</span>
                        <h3>{{ $title }}</h3>
                        <div class="sku-text">SKU: {{ $sku }}</div>
                    </div>

                    <div>
                        <div class="jewellery-price">
                            @if(is_numeric($price))
                                ₹{{ number_format($price) }}
                            @else
                                {{ $price }}
                            @endif
                        </div>
                        <button class="btn-add">ADD TO BAG</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-data">
                <h3>No Items Found</h3>
                <p>Please check if the 'jewellery' table has data.</p>
            </div>
        @endforelse
    </div>

</body>
</html>