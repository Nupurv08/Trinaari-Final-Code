<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; }
        
        .page-header-spacer { padding-top: 140px; } /* Header space */
        
        .policy-container { max-width: 1000px; margin: 0 auto; padding: 0 40px 100px; color: #444; line-height: 1.8; }
        
        .main-title { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #003d2b; text-align: center; margin-bottom: 10px; font-weight: 600; }
        .accent-line { width: 60px; height: 2px; background: #c5a059; margin: 0 auto 50px; }
        
        .intro-text { font-size: 15px; color: #666; background: #fdfbf8; padding: 30px; border: 1px solid #f1ece4; margin-bottom: 50px; border-radius: 4px; }
        
        .term-section { margin-bottom: 40px; }
        .section-label { color: #c5a059; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px; }
        .section-heading { font-family: 'Cormorant Garamond', serif; color: #003d2b; font-size: 1.8rem; margin: 0 0 15px 0; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .section-content { font-size: 14px; color: #555; text-align: justify; }

        @media (max-width: 768px) {
            .page-header-spacer { padding-top: 100px; }
            .main-title { font-size: 2.5rem; }
            .policy-container { padding: 0 20px 60px; }
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <div class="page-header-spacer"></div>

    <main class="policy-container">
        <h1 class="main-title">Terms of Service</h1>
        <div class="accent-line"></div>

        <div class="intro-text">
            Trinaari operates this website. Throughout the site, the terms "we", "us" and "our" refer to Trinaari. By visiting our site or purchasing something from us, you engage in our "Service" and agree to be bound by the following terms and conditions. We reserve the right to update, change or replace any part of these Terms of Service.
        </div>

        <div class="term-section">
            <span class="section-label">Section 1</span>
            <h2 class="section-heading">Online Store Terms</h2>
            <div class="section-content">
                You must be at least the age of majority in your state or province of residence to use this site. Our products may not be used for any illegal or unauthorized purpose. You must not transmit any worms or viruses or any code of a destructive nature. A breach or violation of any of the Terms will result in an immediate termination of your Services.
            </div>
        </div>

        <div class="term-section">
            <span class="section-label">Section 2</span>
            <h2 class="section-heading">General Conditions</h2>
            <div class="section-content">
                We reserve the right to refuse service to anyone for any reason at any time. You agree not to reproduce, duplicate, copy, sell, resell or exploit any portion of the Service, use of the Service, or access to the Service without express written permission by us.
            </div>
        </div>

        <div class="term-section">
            <span class="section-label">Section 3</span>
            <h2 class="section-heading">Accuracy & Timeliness of Information</h2>
            <div class="section-content">
                We are not responsible if information made available on this site is not accurate, complete or current. The material on this site is provided for general information only and should not be relied upon or used as the sole basis for making decisions. It is always better to re-confirm the information before taking risks.
            </div>
        </div>

        <div class="term-section">
            <span class="section-label">Section 4</span>
            <h2 class="section-heading">Modifications to the Service and Prices</h2>
            <div class="section-content">
                Prices for our products are subject to change without notice. We shall not be liable to you or to any third-party for any modification, price change, suspension or discontinuance of the Service.
            </div>
        </div>

        <div class="term-section">
            <span class="section-label">Section 5</span>
            <h2 class="section-heading">Products or Services</h2>
            <div class="section-content">
                Certain products or services may have limited quantities and are subject to return or exchange only according to our Return Policy. We have made every effort to display as accurately as possible the colors and images of our products. We do not warrant that the quality of any products, services, or information purchased will meet your expectations.
            </div>
        </div>

        <div style="margin-top: 60px; text-align: center; padding: 40px; background: #003d2b; color: #fff;">
            <p style="margin-bottom: 10px; font-size: 14px; opacity: 0.8;">Questions about the Terms of Service should be sent to us at:</p>
            <a href="mailto:trinaarifashion@gmail.com" style="color: #c5a059; font-weight: 700; text-decoration: none; border-bottom: 1px solid #c5a059; font-size: 18px;">trinaarifashion@gmail.com</a>
        </div>
    </main>

    @include('layouts.footer')

</body>
</html>