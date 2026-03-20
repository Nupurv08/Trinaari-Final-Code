<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Policy | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; }
        
        /* Wrapper to push content below the sticky header */
        .page-main-content {
            padding-top: 150px; /* Header height ke hisaab se adjust karein */
            padding-bottom: 80px;
            min-height: 80vh;
        }

        .policy-container { 
            max-width: 900px; 
            margin: 0 auto; 
            padding: 0 40px; 
            color: #444; 
            line-height: 1.8; 
        }

        .policy-title {
            font-family: 'Cormorant Garamond', serif; 
            font-size: 3.5rem; 
            color: #003d2b; 
            margin: 10px 0; 
            font-weight: 600; 
            line-height: 1.2;
        }

        .accent-line {
            width: 60px; 
            height: 2px; 
            background: #c5a059; 
            margin: 0 auto 40px;
        }

        .shipping-card {
            margin-bottom: 40px; 
            border-left: 3px solid #c5a059; 
            padding-left: 25px;
            background: #fafafa;
            padding-top: 20px;
            padding-bottom: 20px;
            padding-right: 20px;
        }

        .card-heading {
            font-family: 'Cormorant Garamond', serif; 
            color: #003d2b; 
            font-size: 1.8rem; 
            margin-bottom: 10px; 
            font-weight: 600;
        }

        .email-link {
            color: #003d2b; 
            font-weight: 700; 
            text-decoration: none; 
            border-bottom: 2px solid #c5a059; 
            padding-bottom: 3px; 
            font-size: 16px;
            transition: 0.3s;
        }

        .email-link:hover {
            color: #c5a059;
        }

        @media (max-width: 768px) {
            .page-main-content { padding-top: 100px; }
            .policy-title { font-size: 2.5rem; }
            .policy-container { padding: 0 20px; }
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <div class="page-main-content">
        <div class="policy-container">
            
            <div style="text-align: center; margin-bottom: 50px;">
                <span style="color: #c5a059; letter-spacing: 2px; font-size: 11px; font-weight: 700; text-transform: uppercase;">Customer Care</span>
                <h1 class="policy-title">Shipping Policy</h1>
                <div class="accent-line"></div>
                <p style="font-size: 1.1rem; color: #333; font-weight: 500;">
                    We ship all over India and try to get the best rates for our customers.
                </p>
            </div>

            <div class="shipping-card">
                <h4 class="card-heading">Processing & Dispatch</h4>
                <p>Orders placed Monday through Saturday IST will be processed on the same or following business day and will be shipped within two business days of order placement if the product(s) is(are) in inventory in our warehouse.</p>
            </div>

            <div class="shipping-card">
                <h4 class="card-heading">Delivery Timeline</h4>
                <p>If you want to inquire about the delivery time of a product, do not hesitate to contact us prior to placing your order. Our product delivery timeline is <strong>4-9 days maximum</strong>.</p>
            </div>

            <div class="shipping-card">
                <h4 class="card-heading">Shipping Charges</h4>
                <p>Our shipping charges vary as per the order value and delivery location. Shipping charges for your order will be calculated and displayed at checkout.</p>
            </div>

            <div style="margin-top: 80px; padding-top: 30px; border-top: 1px solid #eee; text-align: center;">
                <p style="margin-bottom: 15px; font-size: 14px;">If you have any further questions, please don't hesitate to contact us at :</p>
                <a href="mailto:trinaarifashion@gmail.com" class="email-link">trinaarifashion@gmail.com</a>
            </div>
        </div>
    </div>

    @include('layouts.footer')

</body>
</html>