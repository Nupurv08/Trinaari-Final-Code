<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trinaari Management Portal | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Georgia', serif; }

        body {
            background-color: #051a14; /* Deep Green */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            overflow: hidden;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            text-align: center;
        }

        .secure-access {
            display: inline-flex;
            align-items: center;
            border: 1px solid #c5a059;
            padding: 8px 20px;
            border-radius: 50px;
            color: #c5a059;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 30px;
            background: rgba(197, 160, 89, 0.05);
        }

        .brand-logo h1 {
            font-size: 42px;
            letter-spacing: 8px;
            font-weight: 300;
            margin-bottom: 5px;
        }

        .brand-logo p {
            font-size: 12px;
            letter-spacing: 4px;
            color: #888;
            text-transform: uppercase;
            margin-bottom: 40px;
        }

        /* Error Message Style */
        .alert-error {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.3);
            color: #ff8888;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .input-group { position: relative; margin-bottom: 20px; }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
        }

        .input-group input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px 15px 15px 45px;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #c5a059;
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-login {
            width: 100%;
            background-color: #c5a059;
            color: #051a14;
            padding: 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
            text-transform: uppercase;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .btn-login:hover { background-color: #d4b475; transform: translateY(-2px); }

        .footer-links {
            margin-top: 40px;
            font-size: 11px;
            color: #555;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 20px;
        }

        .footer-links a {
            color: #888;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .footer-links a:hover { color: #c5a059; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="secure-access">
            <i class="fas fa-lock"></i> Secure Access
        </div>

        <div class="brand-logo">
            <h1>TRINAARI</h1>
            <p>Management Portal</p>
        </div>

        {{-- Error Message Display --}}
        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- FORM ACTION UPDATED --}}
        <form action="{{ url('/admin/login') }}" method="POST">
            @csrf {{-- Very Important for Laravel --}}
            
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="admin_id" placeholder="Administrator ID" required>
            </div>

            <div class="input-group">
                <i class="fas fa-key"></i>
                <input type="password" name="secret_key" placeholder="Secret Key" required>
            </div>

            <button type="submit" class="btn-login">
                Enter Dashboard <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="footer-links">
            <a href="{{ url('/') }}">
                <i class="fas fa-arrow-left"></i> Public Terminal
            </a>
            <p>© 2026 Admin System v1.0</p>
        </div>
    </div>

</body>
</html>