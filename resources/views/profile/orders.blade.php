<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Trinaari Fashions</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-green: #073327; --gold: #C5A059; }
        body { background: #fdfbf8; font-family: 'Montserrat', sans-serif; }
        .orders-section { padding: 100px 20px; min-height: 80vh; }
        .container { max-width: 1000px; margin: 0 auto; }
        .page-title { font-family: 'Cormorant Garamond', serif; color: var(--primary-green); font-size: 3rem; text-align: center; margin-bottom: 50px; }
        
        .empty-state { text-align: center; background: white; padding: 60px; border-radius: 15px; border: 1px dashed #ddd; }
        .empty-state h3 { font-family: 'Cormorant Garamond', serif; font-size: 2rem; color: #333; }
        .btn-shop { display: inline-block; background: var(--primary-green); color: white; padding: 15px 40px; text-decoration: none; margin-top: 25px; transition: 0.3s; font-weight: 600; }
        .btn-shop:hover { background: var(--gold); }
    </style>
</head>
<body>

    @include('layouts.header')

    <section class="orders-section">
        <div class="container">
            <h1 class="page-title">My Royal Orders</h1>

            <div class="empty-state">
                <div style="font-size: 50px; margin-bottom: 20px;">👑</div>
                <h3>Your order history is currently empty.</h3>
                <p>Start your journey with Trinaari by exploring our exclusive collections.</p>
                <a href="{{ url('/') }}" class="btn-shop">CONTINUE SHOPPING</a>
            </div>
        </div>
    </section>

    @include('layouts.footer')

</body>
</html>