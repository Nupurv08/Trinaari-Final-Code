<x-app-layout>
    <style>
        /* Premium Responsive Styles */
        .whats-new-container { margin-top: 50px; padding-bottom: 80px; }
        
        .product-card-premium { 
            background: #fff; 
            border: 1px solid #f2f2f2; 
            transition: 0.4s; 
            position: relative; 
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card-premium:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 12px 30px rgba(0,0,0,0.08); 
        }

        .badge-tag { 
            position: absolute; 
            top: 15px; 
            left: 15px; 
            color: #fff; 
            padding: 5px 12px; 
            font-size: 10px; 
            font-weight: 600; 
            z-index: 10; 
            letter-spacing: 1px; 
            text-transform: uppercase;
        }

        .img-box { 
            height: 400px; 
            overflow: hidden; 
            background: #f9f9f9; 
            position: relative;
        }
        
        .img-box img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: 0.8s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        
        .product-card-premium:hover .img-box img { 
            transform: scale(1.1); 
        }

        /* Floating Action Buttons */
        .product-actions {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            background: rgba(255,255,255,0.9);
            display: flex;
            justify-content: center;
            padding: 10px;
            transition: 0.3s;
            opacity: 0;
            z-index: 20;
        }
        
        .product-card-premium:hover .product-actions {
            bottom: 0;
            opacity: 1;
        }

        .action-btn {
            color: #051a14;
            margin: 0 10px;
            font-size: 1.1rem;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .action-btn:hover { color: #c5a059; }

        /* Mobile Responsive Grid Fix */
        .responsive-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        @media (min-width: 768px) {
            .responsive-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 25px;
            }
        }

        @media (max-width: 768px) {
            .whats-new-container { margin-top: 30px; padding-bottom: 40px; }
            .img-box { height: 280px; } 
            .badge-tag { top: 10px; left: 10px; padding: 4px 8px; font-size: 9px; }
            .product-info { padding: 12px !important; }
            .product-name { font-size: 1rem !important; }
            .price-box span { font-size: 0.9rem !important; }
            .section-title { font-size: 2.2rem !important; }
            /* Mobile par hamesha dikhayein ya hide rakhein (Dhanbad users ke liye cleaner look best hai) */
            .product-actions { display: none; } 
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 whats-new-container">
        <div class="text-center mb-10">
            <h1 class="section-title" style="font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #051a14; text-transform: uppercase; letter-spacing: 4px;">
                What's <span style="color: #c5a059;">New</span>
            </h1>
            <div style="width: 60px; height: 2px; background: #c5a059; margin: 15px auto;"></div>
            <p style="letter-spacing: 3px; color: #888; font-size: 0.8rem; text-transform: uppercase;">
                Discover the Latest Masterpieces from Trinaari
            </p>
        </div>

        <div class="responsive-grid">
            @forelse($results as $product)
                <div class="product-card-premium">
                    
                    {{-- Badge Logic --}}
                    @if(isset($product['is_offer']) && $product['is_offer'] == 1)
                        <span class="badge-tag" style="background: #c5a059;">OFFER</span>
                    @else
                        <span class="badge-tag" style="background: #051a14;">NEW</span>
                    @endif

                    <div class="img-box">
                        <a href="{{ route('product.show', $product['id']) }}">
                            <img src="{{ asset('images/'.$product['folder'].'/'.$product['image']) }}" 
                                 alt="{{ $product['name'] }}" 
                                 onerror="this.src='https://placehold.co/400x600?text=Trinaari+Fashions'">
                        </a>
                        
                        {{-- Hover Actions with Login Check Condition --}}
                        <div class="product-actions">
                            {{-- Add to Cart Link --}}
                            <a href="{{ Auth::check() ? route('cart.add', $product['id']) : route('login') }}" 
                               class="action-btn" 
                               title="{{ Auth::check() ? 'Add to Cart' : 'Login to Add to Cart' }}">
                                <i class="fas fa-shopping-bag"></i>
                            </a>

                            {{-- Wishlist Link --}}
                            <a href="{{ Auth::check() ? route('wishlist.add', $product['id']) : route('login') }}" 
                               class="action-btn" 
                               title="{{ Auth::check() ? 'Add to Wishlist' : 'Login for Wishlist' }}">
                                <i class="far fa-heart"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="product-info" style="padding: 20px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                        <a href="{{ route('product.show', $product['id']) }}" style="text-decoration: none; color: inherit;">
                            <h4 class="product-name" style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; margin-bottom: 8px; color: #051a14; line-height: 1.2;">
                                {{ Str::limit($product['name'], 25) }}
                            </h4>
                            
                            <div class="price-box">
                                @if(isset($product['is_offer']) && $product['is_offer'] == 1 && $product['offer_price'])
                                    <span class="old-price" style="text-decoration: line-through; color: #999; margin-right: 8px; font-size: 0.9rem;">₹{{ number_format($product['offer_price']) }}</span>
                                    <span class="new-price" style="color: #051a14; font-weight: 700; font-size: 1.1rem;">₹{{ number_format($product['price']) }}</span>
                                @else
                                    <span class="new-price" style="color: #051a14; font-weight: 700; font-size: 1.1rem;">₹{{ number_format($product['price']) }}</span>
                                @endif
                            </div>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-500 italic">Curating new legacies. Check back soon!</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>