<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Trinaari</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary-green: #073327; --gold-text: #C5A059; }
        body { margin: 0; font-family: 'Montserrat', sans-serif; background: #F9F9F9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { display: flex; width: 900px; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        
        /* Left Side */
        .login-visual { flex: 1; background: var(--primary-green); color: white; padding: 60px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; position: relative; }
        .visual-img { width: 100px; margin-bottom: 20px; }
        .login-visual h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 15px; }
        .login-visual h2 span { color: var(--gold-text); }
        .login-visual p { font-weight: 300; opacity: 0.8; line-height: 1.6; }

        /* Right Side */
        .login-form-area { flex: 1; padding: 60px; display: flex; flex-direction: column; justify-content: center; }
        .brand-logo-text { font-family: 'Playfair Display', serif; font-size: 1.8rem; letter-spacing: 5px; color: var(--primary-green); margin-bottom: 10px; }
        .form-title { font-size: 0.9rem; letter-spacing: 2px; color: #888; margin-bottom: 40px; text-transform: uppercase; }
        
        .input-group { margin-bottom: 25px; position: relative; }
        .input-group label { display: block; font-size: 0.75rem; font-weight: 600; letter-spacing: 1px; color: var(--primary-green); text-transform: uppercase; margin-bottom: 8px; }
        .input-group input { width: 100%; border: none; border-bottom: 1px solid #ddd; padding: 10px 0; font-family: inherit; font-size: 1rem; outline: none; transition: 0.3s; }
        .input-group input:focus { border-bottom-color: var(--primary-green); }
        .forgot-link { position: absolute; right: 0; top: 0; font-size: 0.75rem; color: var(--gold-text); text-decoration: none; }

        .sign-in-btn { background: var(--primary-green); color: white; border: none; padding: 18px; font-weight: 600; letter-spacing: 2px; cursor: pointer; margin-top: 20px; transition: 0.3s; }
        .sign-in-btn:hover { opacity: 0.9; }

        .divider { text-align: center; margin: 30px 0; position: relative; color: #ccc; font-size: 0.8rem; }
        .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #eee; }
        .divider::before { left: 0; } .divider::after { right: 0; }

        .footer-links { text-align: center; font-size: 0.85rem; color: #666; }
        .footer-links a { color: var(--gold-text); text-decoration: none; font-weight: 600; }
        .back-boutique { display: block; text-align: center; margin-top: 40px; font-size: 0.8rem; color: #888; text-decoration: none; }
         @media (max-width: 900px) {
    body {
        padding: 20px;
        align-items: flex-start; /* Mobile par upar se start ho sake */
    }

    .login-card {
        flex-direction: column; /* Side-by-side ki jagah ek ke niche ek */
        width: 100%;
        max-width: 450px; /* Mobile par card ki width control karne ke liye */
        height: auto;
    }

    .login-visual {
        padding: 40px 20px;
    }

    .login-visual h2 {
        font-size: 2rem;
    }

    .login-form-area {
        padding: 40px 30px;
    }

    .brand-logo-text {
        text-align: center;
        font-size: 1.5rem;
    }

    .form-title {
        text-align: center;
        margin-bottom: 30px;
    }
}

/* Chote mobile screens ke liye extra space fix */
@media (max-width: 480px) {
    .login-form-area {
        padding: 30px 20px;
    }
    
    .sign-in-btn {
        padding: 15px;
    }
}
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-visual">
        <img src="{{ asset('images/tinaarilogo.webp') }}" class="visual-img" alt="Logo">
        <h2>Welcome <span>Back</span></h2>
        <p>Experience the heritage of elegance once again.</p>
    </div>

    <div class="login-form-area">
        <div class="brand-logo-text">TRINAARI</div>
        <div class="form-title">Login to your account</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                @error('email') <small style="color:red">{{ $message }}</small> @enderror
            </div>

            <div class="input-group">
                <label>Password</label>
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot?</a>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="sign-in-btn">SIGN IN</button>
        </form>

        <div class="divider">OR</div>

        <div class="footer-links">
            Don't have an account? <a href="{{ route('register') }}">Create One</a>
        </div>

        <a href="{{ url('/') }}" class="back-boutique">← Back to Boutique</a>
    </div>
</div>

</body>
</html>