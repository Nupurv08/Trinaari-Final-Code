<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy | Trinaari Fashions</title>
    
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { margin: 0; padding: 0; background-color: #fff; font-family: 'Montserrat', sans-serif; color: #444; }
        
        /* Fixed Header ke liye space */
        .page-wrapper { padding-top: 160px; padding-bottom: 80px; } 

        .policy-container { max-width: 900px; margin: 0 auto; padding: 0 40px; }
        
        .header-section { text-align: center; margin-bottom: 60px; }
        .header-section h1 { font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; color: #003d2b; margin: 0; font-weight: 600; }
        .gold-divider { width: 50px; height: 2px; background: #c5a059; margin: 20px auto; }

        .policy-block { margin-bottom: 50px; }
        .policy-block h2 { font-family: 'Cormorant Garamond', serif; color: #003d2b; font-size: 1.8rem; border-bottom: 1px solid #f0f0f0; padding-bottom: 12px; margin-bottom: 20px; }
        .policy-block p { line-height: 1.8; font-size: 15px; margin-bottom: 15px; }

        /* Stylish Note Box (Jo aapke screenshot mein hai) */
        .note-box { 
            background: #fdfbf8; 
            border-left: 4px solid #c5a059; 
            padding: 30px; 
            margin-top: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .note-box h4 { 
            font-family: 'Montserrat', sans-serif; 
            color: #003d2b; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-size: 13px; 
            margin-bottom: 20px;
            font-weight: 700;
        }
        .note-box ul { padding-left: 20px; margin: 0; }
        .note-box li { margin-bottom: 12px; font-size: 14px; line-height: 1.6; }

        @media (max-width: 768px) {
            .page-wrapper { padding-top: 120px; }
            .header-section h1 { font-size: 2.5rem; }
            .policy-container { padding: 0 20px; }
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <main class="page-wrapper">
        <div class="policy-container">
            
            <header class="header-section">
                <h1>Our Policies</h1>
                <div class="gold-divider"></div>
            </header>

            <section class="policy-block">
                <h2>Cancellation Policy</h2>
                <p>1. In case there is an order cancellation, please do so before it is shipped. Once the product is shipped it cannot be cancelled using our website.</p>
            </section>

            <section class="policy-block">
                <h2>Return Policy</h2>
                <p>1. Return/Exchange is available for selected products only. The return information is available on the product page on the website. The return policy of a product can be changed without prior notice.</p>
                <p>2. In case we do not have pick up service available at your location, you would have to self-ship the product to our office Address.</p>
                <p>3. Return/Exchange charges may apply on case to case basis.</p>
            </section>

            <section class="policy-block">
                <h2>Refund Policy</h2>
                <p>• We accept the refund request if there is a mismatch in quality, size, color or design or in case an item is missing/wrong/damaged in a combo order.</p>
                <p>• Once the product has been picked up, the refund is processed on the next <strong>5-7 working days</strong> with the same transaction mode.</p>
            </section>

            <div class="note-box">
                <h4>Note for Return:</h4>
                <ul>
                    <li>The items should be unused and unwashed for hygiene reasons.</li>
                    <li>The product should have the original packaging and tags in place. Items without the original tags will not be accepted.</li>
                    <li>Customized products cannot be returned or exchanged.</li>
                    <li>Return/Exchange requests that are not raised within the return period (Refer product page) will not be accepted.</li>
                </ul>
            </div>

        </div>
    </main>

    @include('layouts.footer')

</body>
</html>