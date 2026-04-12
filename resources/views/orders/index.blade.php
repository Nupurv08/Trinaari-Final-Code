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
        
        /* Navbar ke neeche space (Zaroori) */
        .orders-page-container { padding-top: 160px; min-height: 80vh; padding-bottom: 80px; }
        
        .section-banner { text-align: center; padding: 50px 0; background-color: #fdfbf8; margin-bottom: 50px; }
        .banner-sub { font-size: 10px; letter-spacing: 3px; color: var(--gold); text-transform: uppercase; margin-bottom: 12px; display: block; font-weight: 600; }
        .banner-title { font-family: 'Cormorant Garamond', serif; font-size: 3rem; color: var(--dark-green); margin: 0; text-transform: uppercase; letter-spacing: 5px; }

        .content-area { max-width: 900px; margin: 0 auto; padding: 0 20px; }

        .empty-orders-card { 
            text-align: center; 
            padding: 80px 40px; 
            border: 1px solid #f1ece4; 
            background: #fff;
            border-radius: 4px;
        }
        
        .empty-orders-card h2 { font-family: 'Cormorant Garamond', serif; font-size: 2.4rem; color: var(--dark-green); margin-bottom: 15px; }
        .empty-orders-card p { color: #888; font-size: 14px; margin-bottom: 35px; letter-spacing: 0.5px; }

        .btn-luxury { 
            display: inline-block; 
            padding: 18px 50px; 
            border: 1px solid var(--dark-green); 
            color: var(--dark-green); 
            text-decoration: none; 
            font-size: 11px; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            transition: 0.3s;
        }
        .btn-luxury:hover { background: var(--dark-green); color: #fff; }

        @media (max-width: 768px) {
            .orders-page-container { padding-top: 120px; }
            .banner-title { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    @include('layouts.header')

    <div class="orders-page-container">
        <header class="section-banner">
            <span class="breadcrumb">TRINAARI HERITAGE</span>
            <h1 class="banner-title">My Orders</h1>
        </header>

        <div class="content-area">
            @if(isset($orders) && count($orders) > 0)
                {{-- Orders list logic --}}
            @else
                <div class="empty-orders-card">
                    <i class="fas fa-crown" style="font-size: 40px; color: var(--gold); margin-bottom: 25px; display: block;"></i>
                    <h2>Your History is Empty</h2>
                    <p>It seems you haven't started your Trinaari collection yet. <br> Explore our latest sarees and jewellery pieces.</p>
                    <a href="{{ url('/') }}" class="btn-luxury">Explore Collection</a>
                </div>
            @endif
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>