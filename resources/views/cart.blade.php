<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Shopping Bag | Trinaari Fashions</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .cart-container { max-width: 1100px; margin: 100px auto; padding: 20px; font-family: 'Montserrat', sans-serif; min-height: 60vh; }
        .cart-header { text-align: center; margin-bottom: 50px; font-family: 'Cormorant Garamond', serif; color: #073327; }
        .cart-header h1 { font-size: 3.5rem; margin: 0; }
        .cart-header span { color: #C5A059; font-style: italic; }

        .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; background: #fff; }
        .cart-table th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; color: #888; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 2px; }
        .cart-table td { padding: 25px 15px; border-bottom: 1px solid #f9f9f9; vertical-align: middle; }
        
        .product-item { display: flex; align-items: center; gap: 20px; }
        .product-item img { width: 85px; height: 115px; object-fit: cover; border-radius: 2px; border: 1px solid #eee; background: #f9f9f9; }
        .product-item h4 { margin: 0 0 5px 0; font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #073327; }
        
        .price-text { color: #333; font-weight: 600; font-size: 1.1rem; }
        .quantity-badge { background: #fdfbf8; padding: 8px 18px; border-radius: 50px; font-size: 0.9rem; border: 1px solid #eee; font-weight: 600; }

        .cart-summary { display: flex; justify-content: flex-end; margin-top: 50px; }
        .summary-box { width: 400px; background: #fdfbf8; padding: 40px; border: 1px solid #f1ece4; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 1.1rem; }

        .checkout-btn { 
            width: 100%; background: #073327; color: white; padding: 20px; 
            border: none; cursor: pointer; text-decoration: none; 
            display: inline-block; text-align: center; margin-top: 15px;
            letter-spacing: 2px; font-weight: 600; transition: 0.3s; font-size: 0.85rem;
        }
        .checkout-btn:hover { background: #C5A059; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        .remove-link { 
            color: #999; text-decoration: none; font-size: 0.7rem; 
            letter-spacing: 1px; text-transform: uppercase; transition: 0.3s; 
            border-bottom: 1px solid transparent; cursor: pointer; 
        }
        .remove-link:hover { color: #d9534f; border-color: #d9534f; }
        
        .empty-cart { text-align: center; padding: 120px 0; }
        .empty-cart p { color: #888; font-size: 1.2rem; font-style: italic; }
        .cart-mobile-list { display: none; }

    /* --- RESPONSIVE FIX --- */
    @media (max-width: 768px) {
        /* 1. Hide the table on mobile */
        .cart-table { display: none; }

        /* 2. Show the mobile-friendly list */
        .cart-mobile-list { display: block; margin-top: 20px; }

        .cart-mobile-item {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid #eee;
            gap: 15px;
            align-items: center;
        }

        .cart-mobile-img { width: 80px; height: 100px; object-fit: cover; border-radius: 5px; }

        .cart-mobile-info { flex: 1; }
        .cart-mobile-info h4 { margin: 0; font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #073327; }
        .cart-mobile-info p { margin: 5px 0; font-size: 0.9rem; color: #c5a059; font-weight: 600; }
        
        .cart-mobile-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .qty-input {
            width: 40px;
            height: 30px;
            text-align: center;
            border: 1px solid #eee;
            border-radius: 50%;
            font-weight: bold;
        }
        
        /* Heading adjust for mobile */
        .shopping-bag-header h1 { font-size: 2.5rem; text-align: center; }
    }
    </style>
</head>
<body>

    @include('layouts.header')

    <div class="cart-container">
        <div class="cart-header">
            <h1>Shopping <span>Bag</span></h1>
        </div>

        @if(session('success'))
            <div style="background: #073327; color: #C5A059; padding: 15px; margin-bottom: 30px; text-align: center; font-weight: 600; letter-spacing: 1px;">
                {{ session('success') }} ✨
            </div>
        @endif

        @if(count($cart) > 0)
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>PRODUCT</th>
                        <th>PRICE</th>
                        <th>QTY</th>
                        <th>SUBTOTAL</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0 @endphp
                    @foreach($cart as $id => $details)
                        @php 
                            // Safely clean and convert price
                            $cleanPrice = (float) preg_replace('/[^0-9.]/', '', $details['price']);
                            // Agar cleaning ke baad bhi 0 ya 1 aa raha hai, toh original price try karein
                            if($cleanPrice <= 1 && (float)$details['price'] > 1) {
                                $cleanPrice = (float)$details['price'];
                            }
                            
                            $subtotal = $cleanPrice * (int)$details['quantity'];
                            $total += $subtotal;
                            
                            // Image folder logic
                            $folder = $details['folder'] ?? (str_contains($id, 'J') ? 'Jewelleries' : 'sarees');
                            $imagePath = asset('images/' . $folder . '/' . $details['image']);
                        @endphp
                        <tr>
                            <td>
                                <div class="product-item">
                                    <img src="{{ $imagePath }}" 
                                         onerror="this.src='https://placehold.co/400x500?text=Trinaari'" 
                                         alt="{{ $details['name'] }}">
                                    <div>
                                        <h4>{{ $details['name'] }}</h4>
                                        <small style="color: #bbb; text-transform: uppercase; letter-spacing: 1px;">Category: {{ $folder == 'Jewelleries' ? 'Jewellery' : 'Saree' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="price-text">₹ {{ number_format($cleanPrice) }}</span></td>
                            <td><span class="quantity-badge">{{ $details['quantity'] }}</span></td>
                            <td><span class="price-text" style="color: #073327;">₹ {{ number_format($subtotal) }}</span></td>
                            <td>
                                {{-- Changed url() to route() for better mapping and fixed 404 --}}
                                <a href="{{ route('cart.remove', $id) }}" class="remove-link">REMOVE</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="cart-summary">
                <div class="summary-box">
                    <div class="summary-row" style="border-bottom: 1px solid #f1ece4; padding-bottom: 20px; margin-bottom: 25px;">
                        <strong style="letter-spacing: 2px; color: #888; font-size: 0.8rem;">ESTIMATED TOTAL</strong>
                        <strong style="color: #073327; font-size: 1.8rem;">₹ {{ number_format($total) }}</strong>
                    </div>
                    <p style="font-size: 0.8rem; color: #999; margin-bottom: 25px; line-height: 1.5;">Complimentary shipping on all Heritage Collection orders within India. Taxes calculated at checkout.</p>
                    <a href="{{ url('/checkout') }}" class="checkout-btn">PROCEED TO CHECKOUT</a>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <p>Your shopping bag is currently empty.</p>
                <br>
                <a href="{{ url('/sarees') }}" style="color: #C5A059; text-decoration: none; border-bottom: 1px solid; font-weight: 600; letter-spacing: 1px;">CONTINUE SHOPPING</a>
            </div>
        @endif
    </div>

    @include('layouts.footer')

</body>
</html>