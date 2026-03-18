<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Legacy | Trinaari Fashions</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .error-text { color: #d9534f; font-size: 0.8rem; margin-top: 5px; display: block; }
        .input-error { border: 1px solid #d9534f !important; }
    </style>
</head>
<body class="register-page-body">

    <div class="reg-container">
        <div class="reg-box">
            
            <div class="reg-visual">
                <div class="reg-overlay">
                    <span class="reg-tag">Exclusive Access</span>
                    <h2>Become a Part of <br><span class="accent-gold">Trinaari's Legacy.</span></h2>
                    <p>Register to unlock personalized styling, early access to new collections, and royal rewards.</p>
                    
                    <div class="reg-features">
                        <div class="f-item"><span>✦</span> Handcrafted Heirlooms</div>
                        <div class="f-item"><span>✦</span> Priority Concierge</div>
                        <div class="f-item"><span>✦</span> Sustainable Luxury</div>
                    </div>
                </div>
            </div>

            <div class="reg-form-content">
                <div class="form-header">
                    <h3 class="brand-name">TRINAARI</h3>
                    <p class="form-subtitle">Create Your Account</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="auth-form reg-grid">
                    @csrf <div class="input-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Ayesha Khan" required autofocus>
                        @error('name') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ayesha@example.com" required>
                        @error('email') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+91 XXXXX XXXXX">
                        @error('phone') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                        @error('password') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                    </div>

                    <div class="terms-check">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">I agree to the <a href="{{ url('/terms') }}">Terms & Conditions</a></label>
                    </div>

                    <button type="submit" class="btn-reg-submit">CREATE ACCOUNT</button>

                    <div class="switch-auth">
                        Already have an account? <a href="{{ route('login') }}">Login Here</a>
                    </div>
                </form>

                <div class="back-home">
                    <a href="{{ url('/') }}">← Back to Gallery</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>