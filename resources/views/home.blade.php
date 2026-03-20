<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trinaari Fashions | Crafting Legacies</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
<x-app-layout>
    <style>
        :root { --dark-green: #003d2b; --gold: #c5a059; --soft-cream: #fdfbf8; }
        body { margin: 0; padding: 0; overflow-x: hidden; background-color: #fff; }
        
        /* Hero Slider */
        .hero-slider { position: relative; height: 100vh; overflow: hidden; background: #000; }
        .hero-slide {
            position: absolute; inset: 0; background-size: cover; background-position: center;
            display: flex; align-items: center; justify-content: center; text-align: center;
            opacity: 0; transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1); z-index: 1;
        }
        .hero-slide.active { opacity: 1; z-index: 10; }
        .hero-content-wrapper { color: #ffffff; max-width: 900px; padding: 0 20px; }
        .top-tag { font-family: 'Montserrat', sans-serif; font-size: 13px; letter-spacing: 5px; color: var(--gold); display: block; margin-bottom: 20px; text-transform: uppercase; }
        .main-title { font-family: 'Cormorant Garamond', serif; font-size: 80px; line-height: 1.1; margin-bottom: 40px; }
        .hero-btn-outline {
            display: inline-block; padding: 14px 35px; border: 1px solid var(--gold);
            color: #fff; text-decoration: none; font-family: 'Montserrat', sans-serif;
            font-size: 11px; letter-spacing: 3px; text-transform: uppercase; transition: 0.4s;
        }
        .hero-btn-outline:hover { background: var(--gold); color: #000; }

        /* Shop By Categories */
        .categories-section { padding: 80px 0; text-align: center; }
        .category-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .category-grid { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; }
        .cat-card-premium { 
            flex: 0 0 320px; position: relative; text-decoration: none; 
            border-radius: 15px; overflow: hidden; height: 420px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: 0.4s ease;
        }
        .cat-img-box { position: relative; width: 100%; height: 100%; }
        .cat-img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.8s ease; }
        .cat-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(0,61,43,0.9) 0%, rgba(0,0,0,0) 50%);
            display: flex; flex-direction: column; justify-content: flex-end; 
            padding: 25px; text-align: left;
        }
        .cat-title { color: var(--gold); font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 700; margin: 0; }
        .cat-subtitle { color: #fff; font-family: 'Montserrat', sans-serif; font-size: 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; margin-top: 8px; }
        .gold-line { width: 40px; height: 2px; background: var(--gold); margin-top: 12px; }
        .cat-card-premium:hover { transform: translateY(-10px); }

        /* About Section - Responsive View */
        .about-section { padding: 100px 0; background-color: var(--soft-cream); }
        .about-wrapper { 
            display: flex; align-items: center; gap: 50px; 
            max-width: 1100px; margin: 0 auto; padding: 0 20px; 
        }
        .about-image-api { flex: 1; position: relative; }
        .api-blob { 
            width: 100%; height: 450px; 
            background: url('{{ asset("images/tinaarilogo.webp") }}') center/contain no-repeat;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; 
            background-color: #f0ece6;
            animation: blob-animate 10s infinite alternate;
        }
        @keyframes blob-animate {
            from { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            to { border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%; }
        }
        .about-text { flex: 1; text-align: left; }
        .api-badge { 
            display: inline-flex; align-items: center; background: #fff; 
            padding: 8px 15px; border-radius: 50px; font-size: 11px; 
            font-weight: 700; color: var(--dark-green); box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px; letter-spacing: 1px; text-transform: uppercase;
        }
        .dot { width: 6px; height: 6px; background: var(--gold); border-radius: 50%; margin-right: 10px; }
        .about-text h2 { 
            font-family: 'Cormorant Garamond', serif; font-size: 3.5rem; 
            color: var(--dark-green); margin-bottom: 20px; line-height: 1.1; 
        }
        .accent-text { color: var(--gold); font-style: italic; }
        .api-description { 
            font-family: 'Montserrat', sans-serif; font-size: 1rem; 
            line-height: 1.8; color: #555; 
        }

        @media (max-width: 768px) {
            .about-wrapper { flex-direction: column; text-align: center; }
            .about-text { text-align: center; }
            .main-title { font-size: 40px; }
            .api-blob { height: 300px; margin-bottom: 30px; }
            .about-text h2 { font-size: 2.5rem; }
            .category-grid { flex-direction: column; align-items: center; }
        }
    </style>
</head>

<body>

@include('layouts.header')

<main>
    <section class="hero-slider">
        <div class="slides-container">
            <div class="hero-slide active" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('images/slide1.webp') }}');">
                <div class="hero-content-wrapper">
                    <span class="top-tag">TIMELESS ROYAL ELEGANCE</span>
                    <h1 class="main-title">Where Tradition <br> Meets Grandeur.</h1>
                    <a href="{{ route('whats.new') }}" class="hero-btn-outline">WHATS NEW</a>
                </div>
            </div>

            <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/2slide.webp') }}');">
                <div class="hero-content-wrapper">
                    <span class="top-tag">REDEFINING ETHNIC LUXURY</span>
                    <h1 class="main-title">Crafting Legacies <br> In Every Stitch.</h1>
                    <a href="{{ route('category.sarees') }}" class="hero-btn-outline">EXPLORE SAREES</a>
                </div>
            </div>

            <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('images/slide3.webp') }}');">
                <div class="hero-content-wrapper">
                    <span class="top-tag">HANDCRAFTED HEIRLOOMS</span>
                    <h1 class="main-title">Jewels That Tell <br> A Royal Story.</h1>
                    <a href="{{ route('category.jewellery') }}" class="hero-btn-outline">DISCOVER JEWELLERY</a>
                </div>
            </div>
        </div>
    </section>

    <section class="categories-section">
        <div class="category-container">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 2.8rem; color: var(--dark-green); margin-bottom: 50px;">Shop By Categories</h2>
            <div class="category-grid">
                <a href="{{ route('category.sarees') }}" class="cat-card-premium">
                    <div class="cat-img-box">
                        <img src="{{ asset('images/shop_by_categories1.webp') }}" alt="Sarees">
                        <div class="cat-overlay">
                            <h3 class="cat-title">Timeless Elegance</h3>
                            <span class="cat-subtitle">SHOP PREMIUM SAREES</span>
                            <div class="gold-line"></div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('category.jewellery') }}" class="cat-card-premium">
                    <div class="cat-img-box">
                        <img src="{{ asset('images/shop_by_categories2.webp') }}" alt="Jewellery">
                        <div class="cat-overlay">
                            <h3 class="cat-title">Complete Your Look</h3>
                            <span class="cat-subtitle">EXPLORE FINE JEWELLERY</span>
                            <div class="gold-line"></div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('whats.new') }}" class="cat-card-premium">
                    <div class="cat-img-box">
                        <img src="{{ asset('images/slide3.webp') }}" alt="Best Sellers">
                        <div class="cat-overlay">
                            <h3 class="cat-title">Loved By All</h3>
                            <span class="cat-subtitle">SHOP OUR BEST SELLERS</span>
                            <div class="gold-line"></div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

   <section id="about-us" class="about-section" style="padding: 100px 0; background-color: #fff; display: flex; align-items: center; justify-content: flex-start; scroll-margin-top: 80px;">
    <div class="container" style="max-width: 1200px; margin-left: auto; margin-right: auto; padding: 0 40px;">
        
        <div style="display: flex; flex-direction: column; align-items: flex-start; text-align: left; max-width: 800px;">
            
            <div style="display: inline-flex; align-items: center; background: #f4f6f5; padding: 6px 16px; border-radius: 50px; margin-bottom: 25px;">
                <span style="width: 6px; height: 6px; background: #c5a059; border-radius: 50%; margin-right: 10px;"></span>
                <span style="font-family: 'Montserrat', sans-serif; font-size: 10px; font-weight: 700; color: #051a14; letter-spacing: 1px; text-transform: uppercase;">ESTABLISHED 2024</span>
            </div>

            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 4rem; color: #003d2b; margin: 0 0 25px 0; line-height: 1.1; font-weight: 600;">
                Crafting <span style="color: #c5a059; font-style: italic;">Legacies.</span>
            </h2>

            <p style="font-family: 'Montserrat', sans-serif; font-size: 1.05rem; line-height: 1.8; color: #444; margin: 0 0 30px 0;">
                Trinaari Fashions operates at the intersection of <strong style="color: #333;">Traditional Artistry</strong> and <strong style="color: #333;">Modern Silhouettes</strong>. Our protocol ensures every stitch reflects timeless elegance and sustainable luxury.
            </p>
        </div>
    </div>
</section>

     <!-- WHY US -->
    <section class="why-us section-padding" style="background-color: #fdfbf8; padding: 60px 0;">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="section-title" style="font-family: 'Cormorant Garamond', serif; font-size: 2.8rem; color: #003d2b; text-transform: uppercase; letter-spacing: 2px;">
                Why Choose Us?
            </h2>
            <div style="width: 50px; height: 2px; background: #c5a059; margin: 10px auto;"></div>
        </div>

        <div class="features-mobile-wrapper">
            <div class="features-grid">
                
                <div class="feature-box">
                    <div class="icon-wrapper">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#c5a059" stroke-width="1.2">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <h4>Premium Fabric</h4>
                    <p>Ethically sourced high-grade materials that define comfort and longevity.</p>
                </div>

                <div class="feature-box">
                    <div class="icon-wrapper">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#c5a059" stroke-width="1.2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 8l-4 4 4 4 4-4-4-4z"></path>
                        </svg>
                    </div>
                    <h4>Exclusive Designs</h4>
                    <p>Limited edition masterpieces, blending royal heritage with modern aesthetics.</p>
                </div>

                <div class="feature-box">
                    <div class="icon-wrapper">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#c5a059" stroke-width="1.2">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p>Experience seamless, secure shipping across the nation, right to your doorstep.</p>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
    /* Desktop Grid Settings */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .feature-box {
        background: #fff;
        padding: 40px 30px;
        text-align: center;
        border: 1px solid #f2f2f2;
        border-radius: 15px;
        transition: 0.4s ease;
    }

    .feature-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.05);
    }

    .icon-wrapper {
        margin-bottom: 20px;
        display: flex;
        justify-content: center;
    }

    .feature-box h4 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        color: #003d2b;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .feature-box p {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9rem;
        color: #666;
        line-height: 1.6;
    }

    /* Mobile Slide Bar Styles */
    @media (max-width: 768px) {
        .features-mobile-wrapper {
            overflow-x: auto;
            white-space: nowrap;
            padding: 10px 0 30px 0;
            scrollbar-width: none; /* Hide scrollbar Firefox */
            -ms-overflow-style: none; /* Hide scrollbar IE/Edge */
        }

        .features-mobile-wrapper::-webkit-scrollbar {
            display: none; /* Hide scrollbar Chrome/Safari */
        }

        .features-grid {
            display: inline-flex;
            grid-template-columns: none;
            gap: 15px;
            padding: 0 10px;
        }

        .feature-box {
            width: 280px; /* Card width on mobile slider */
            white-space: normal; /* Restore text wrapping inside card */
            display: inline-block;
            vertical-align: top;
        }

        .section-title {
            font-size: 2rem !important;
        }
    }
</style>
<section class="testimonials section-padding" style="background-color: #fff; padding: 80px 0; overflow: hidden;">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title" style="font-family: 'Cormorant Garamond', serif; font-size: 2.8rem; color: #003d2b; text-transform: uppercase; letter-spacing: 2px;">
                Voices of <span style="color: #c5a059;">Elegance</span>
            </h2>
            <div style="width: 60px; height: 2px; background: #c5a059; margin: 15px auto;"></div>
        </div>
        
        <div class="testimonial-slider-wrapper">
            <div class="testimonial-grid">
                
                <div class="testimonial-card">
                    <div class="stars" style="color: #c5a059; font-size: 1.2rem; margin-bottom: 15px;">★★★★★</div>
                    <p style="font-family: 'Montserrat', sans-serif; font-size: 0.95rem; line-height: 1.8; color: #555; font-style: italic;">
                        "The Banarasi Silk saree I ordered is a masterpiece. The detailing is so intricate, it truly feels like a royal heirloom. Highly impressed!"
                    </p>
                    <div style="margin-top: 25px;">
                        <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #003d2b; margin: 0; font-weight: 700;">— Ayesha Khan</h4>
                        <span class="location" style="font-family: 'Montserrat', sans-serif; font-size: 0.75rem; color: #c5a059; text-transform: uppercase; letter-spacing: 2px; font-weight: 600;">Mumbai</span>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="stars" style="color: #c5a059; font-size: 1.2rem; margin-bottom: 15px;">★★★★★</div>
                    <p style="font-family: 'Montserrat', sans-serif; font-size: 0.95rem; line-height: 1.8; color: #555; font-style: italic;">
                        "Trinaari's jewellery collection is breathtaking. The Kundan set I bought for my sister's wedding was the talk of the evening. Pure luxury."
                    </p>
                    <div style="margin-top: 25px;">
                        <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #003d2b; margin: 0; font-weight: 700;">— Megha Sharma</h4>
                        <span class="location" style="font-family: 'Montserrat', sans-serif; font-size: 0.75rem; color: #c5a059; text-transform: uppercase; letter-spacing: 2px; font-weight: 600;">Delhi</span>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="stars" style="color: #c5a059; font-size: 1.2rem; margin-bottom: 15px;">★★★★★</div>
                    <p style="font-family: 'Montserrat', sans-serif; font-size: 0.95rem; line-height: 1.8; color: #555; font-style: italic;">
                        "Finally found a brand that understands modern ethnic wear. The fabric is so breathable and the fit is just perfect. Will shop again!"
                    </p>
                    <div style="margin-top: 25px;">
                        <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: #003d2b; margin: 0; font-weight: 700;">— Priyanshu Singh</h4>
                        <span class="location" style="font-family: 'Montserrat', sans-serif; font-size: 0.75rem; color: #c5a059; text-transform: uppercase; letter-spacing: 2px; font-weight: 600;">Bangalore</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
    /* Desktop Grid Styles */
    .testimonial-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .testimonial-card {
        background: #fdfbf8;
        padding: 45px 35px;
        border-radius: 15px;
        text-align: center;
        border: 1px solid rgba(197, 160, 89, 0.1);
        transition: 0.4s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    }

    .testimonial-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        background: #fff;
        border-color: #c5a059;
    }

    /* Mobile Slide Bar (Horizontal Scroll) Logic */
    @media (max-width: 768px) {
        .testimonial-slider-wrapper {
            overflow-x: auto;
            white-space: nowrap;
            padding: 10px 0 40px 0;
            scrollbar-width: none; /* Hide scrollbar Firefox */
            -ms-overflow-style: none; /* Hide scrollbar IE/Edge */
            cursor: grab;
        }

        .testimonial-slider-wrapper::-webkit-scrollbar {
            display: none; /* Hide scrollbar Chrome/Safari */
        }

        .testimonial-grid {
            display: inline-flex;
            grid-template-columns: none;
            gap: 20px;
            padding: 0 15px;
        }

        .testimonial-card {
            width: 300px; /* Card size on mobile slider */
            white-space: normal; /* To wrap text inside the card */
            display: inline-block;
            vertical-align: top;
            text-align: left; /* Align text left for better mobile reading */
        }

        .section-title {
            font-size: 2rem !important;
        }
    }
</style>
    @include('layouts.footer')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.hero-slide');
        let current = 0;
        function nextSlide() {
            if(slides.length === 0) return;
            slides[current].classList.remove('active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('active');
        }
        setInterval(nextSlide, 5000);
    });
</script>
</x-app-layout>
</body>
</html>