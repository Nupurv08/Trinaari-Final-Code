<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Trinaari Fashions</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-green: #073327; --gold-text: #C5A059; }
        body { margin: 0; font-family: 'Montserrat', sans-serif; background: #F9F9F9; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; box-sizing: border-box; }
        
        .reset-card { width: 100%; max-width: 450px; background: white; border-radius: 12px; padding: 50px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; }
        
        .brand-logo { width: 80px; height: auto; margin-bottom: 20px; }
        .brand-name { font-family: 'Playfair Display', serif; font-size: 1.8rem; letter-spacing: 5px; color: var(--primary-green); margin-bottom: 30px; display: block; text-decoration: none; }
        
        .instruction-text { font-size: 0.85rem; color: #666; line-height: 1.6; margin-bottom: 35px; font-weight: 400; }
        
        .input-group { margin-bottom: 30px; text-align: left; position: relative; }
        .input-group label { display: block; font-size: 0.7rem; font-weight: 600; letter-spacing: 1px; color: var(--primary-green); text-transform: uppercase; margin-bottom: 10px; }
        .input-group input { width: 100%; border: none; border-bottom: 1px solid #ddd; padding: 12px 0; font-family: inherit; font-size: 1rem; outline: none; transition: 0.3s; background: transparent; }
        .input-group input:focus { border-bottom-color: var(--primary-green); }

        .reset-btn { background: var(--primary-green); color: white; border: none; padding: 18px; font-weight: 600; letter-spacing: 2px; cursor: pointer; transition: 0.3s; width: 100%; text-transform: uppercase; font-size: 0.85rem; margin-top: 10px; }
        .reset-btn:hover { background: #0a4435; box-shadow: 0 5px 15px rgba(7, 51, 39, 0.2); }

        .back-link { display: block; margin-top: 30px; font-size: 0.75rem; color: var(--gold-text); text-decoration: none; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }
        .back-link:hover { text-decoration: underline; }

        /* Alert Styles */
        .status-box { padding: 12px; font-size: 0.8rem; border-radius: 4px; margin-bottom: 25px; text-align: left; line-height: 1.4; }
        .success-box { background: #f4fff7; color: #28a745; border-left: 4px solid #28a745; }
        .error-box { background: #fff5f5; color: #d9534f; border-left: 4px solid #d9534f; }
        
        @media (max-width: 480px) {
            .reset-card { padding: 40px 25px; }
        }
    </style>
</head>
<body>

<div class="reset-card">
    <a href="{{ url('/') }}" style="text-decoration: none;">
        <img src="{{ asset('images/tinaarilogo.webp') }}" class="brand-logo" alt="Trinaari Logo">
        <span class="brand-name">TRINAARI</span>
    </a>

    <p class="instruction-text">
        Forgot your password? Enter your email address and we'll send you a secure link to reset it.
    </p>

    @if (session('status'))
        <div class="status-box success-box">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="status-box error-box">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="input-group">
            <label for="email">Registered Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
        </div>

        <button type="submit" class="reset-btn">
            SEND RESET LINK
        </button>
    </form>

    <a href="{{ route('login') }}" class="back-link">← Return to Login</a>
</div>

</body>
</html>