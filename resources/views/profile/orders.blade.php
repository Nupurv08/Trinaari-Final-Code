<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --dark-green: #003d2b; --gold: #c5a059; }
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; }
        
        /* Fixed Header Spacing */
        .orders-wrapper { padding-top: 140px; min-height: 85vh; padding-bottom: 80px; }
        
        /* Premium Header Section */
        .section-header { text-align: center; padding: 50px 0; background-color: #fdfbf8; margin-bottom: 50px; border-bottom: 1px solid #f2f2f2; }
        .breadcrumb { font-size: 11px; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; margin-bottom: 12px; display: block; font-weight: 600; }
        .section-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 3.2rem; color: var(--dark-green); margin: 0; text-transform: uppercase; letter-spacing: 5px; font-weight: 700; }

        .container-custom { max-width: 900px; margin: 0 auto; padding: 0 25px; }

        /* Empty State Styling - Premium Look */
        .empty-state { 
            text-align: center; 
            padding: 80px 40px; 
            border: 1px solid #f1ece4; 
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.02);
            border-radius: 4px;
        }
        
        .crown-icon { font-size: 50px; margin-bottom: 25px; display: block; filter: grayscale(0.2); }
        
        .empty-state h3 { 
            font-family: 'Cormorant Garamond', serif; 
            font-size: 2.4rem; 
            color: var(--dark-green); 
            margin-bottom: 15px; 
            font-weight: 600;
        }
        
        .empty-state p { 
            color: #777; 
            font-size: 0.95rem; 
            margin-bottom: 35px; 
            letter-spacing: 0.5px; 
            line-height: 1.6;
        }

        .btn-shop { 
            display: inline-block; 
            padding: 18px 50px; 
            border: 1px solid var(--dark-green); 
            background: transparent;
            color: var(--dark-green); 
            text-decoration: none; 
            font-size: 11px; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 3px; 
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-shop:hover { 
            background: var(--dark-green); 
            color: #fff; 
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,61,43,0.15);
        }

        /* Order Card - If data exists */
        .order-card { 
            border: 1px solid #eee; 
            margin-bottom: 25px; 
            background: #fff; 
            transition: 0.3s;
        }
        .order-card:hover { border-color: var(--gold); }

        @media (max-width: 768px) {
            .orders-wrapper { padding-top: 100px; }
            .section-header h1 { font-size: 2.4rem; letter-spacing: 3px; }
            .empty-state { padding: 60px 20px; }
            .empty-state h3 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="orders-wrapper">
        <header class="section-header">
            <span class="breadcrumb">Your Royal History</span>
            <h1>My <span style="color: var(--gold);">Orders</span></h1>
        </header>

        <div class="container-custom">
            {{-- Order listing logic --}}
            @forelse($orders ?? [] as $order)
                {{-- Agar order ho toh yahan list aayegi --}}
                <div class="order-card">
                    <div style="padding: 20px; text-align: center;">
                        <p>Order #{{ $order->id }} - Status: Processing</p>
                    </div>
                </div>
            @empty
                {{-- Empty State Match --}}
                <div class="empty-state">
                    <span class="crown-icon">👑</span>
                    <h3>Your order history is empty.</h3>
                    <p>Start your royal journey with Trinaari by exploring our <br> handpicked exclusive collections.</p>
                    <a href="{{ url('/') }}" class="btn-shop">Explore Collection</a>
                </div>
            @endforelse
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>