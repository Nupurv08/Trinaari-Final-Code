<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trinaari Fashions | Crafting Legacies</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    @include('layouts.header')

    <main>
        <section class="hero">
            <div class="hero__slides">
                <div class="slide slide-1 active" style="background-image: url('{{ asset('images/slide1.webp') }}');">
                    <div class="hero-overlay">
                        <div class="container">
                            <div class="hero-content">
                                <span class="hero-tag">Handcrafted Heirlooms</span>
                                <h1>Jewels That Tell <br> A Royal Story.</h1>
                                <div class="hero-btns">
                                    <a href="{{ url('/jewellery') }}" class="btn-hero">DISCOVER JEWELLERY</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide slide-2" style="background-image: url('{{ asset('images/2slide.webp') }}');">
                    <div class="hero-overlay">
                        <div class="container">
                            <div class="hero-content">
                                <span class="hero-tag">Redefining Ethnic Luxury</span>
                                <h1>Crafting Legacies <br> In Every Stitch.</h1>
                                <div class="hero-btns">
                                    <a href="{{ url('/sarees') }}" class="btn-hero">EXPLORE SAREES</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slide slide-3" style="background-image: url('{{ asset('images/slide3.webp') }}');">
                    <div class="hero-overlay">
                        <div class="container">
                            <div class="hero-content">
                                <span class="hero-tag">Timeless Royal Elegance</span>
                                <h1>Where Tradition <br> Meets Grandeur.</h1>
                                <div class="hero-btns">
                                    <a href="{{ url('/whats-new') }}" class="btn-hero">WHATS NEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="categories section-padding">
            <div class="container">
                <h2 class="section-title" style="text-align: center; margin-bottom: 30px;">Shop By Categories</h2>
                <div class="category-grid">
                    <div class="category-card">
                        <div class="img-box">
                            <img src="{{ asset('images/shop_by_categories1.webp') }}" alt="Sarees">
                        </div>
                        <div class="category-info">
                            <h3>Timeless Elegance</h3>
                            <p>Shop Premium Sarees</p>
                        </div>
                    </div>

                    <div class="category-card">
                        <div class="img-box">
                            <img src="{{ asset('images/shop_by_categories2.webp') }}" alt="Jewellery">
                        </div>
                        <div class="category-info">
                            <h3>Complete Your Look</h3>
                            <p>Explore Fine Jewellery</p>
                        </div>
                    </div>

                    <div class="category-card">
                        <div class="img-box">
                            <img src="{{ asset('images/slide3.webp') }}" alt="New Arrivals">
                        </div>
                        <div class="category-info">
                            <h3>Loved By All</h3>
                            <p>Shop Our Best Sellers</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about section-padding">
            <div class="container about-wrapper">
                <div class="about-image-api">
                    <div class="api-blob"></div>
                </div>
                <div class="about-text">
                    <div class="api-badge">
                        <span class="dot"></span> Established 2024
                    </div>
                    <h2 class="section-title">Crafting <span class="accent-text">Legacies.</span></h2>
                    <p class="api-description">
                        Trinaari Fashions operates at the intersection of <strong>Traditional Artistry</strong> and <strong>Modern Silhouettes</strong>. Our protocol ensures every stitch reflects timeless elegance and sustainable luxury.
                    </p>
                    <div class="btn-group-api">
                        <a href="{{ url('/our-story') }}" class="btn-api-primary">Read Our Story</a>
                        <a href="{{ url('/documentation') }}" class="btn-api-secondary">Documentation</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-us section-padding">
            <div class="container">
                <h2 class="section-title" style="text-align: center; margin-bottom: 40px;">Why Choose Trinaari?</h2>
                <div class="features">
                    <div class="feature-box">
                        <div class="icon-wrapper">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                            </svg>
                        </div>
                        <h4>Premium Fabric</h4>
                        <p>Ethically sourced high-grade materials that define comfort and longevity.</p>
                    </div>

                    <div class="feature-box">
                        <div class="icon-wrapper">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 8l-4 4 4 4 4-4-4-4z"></path>
                            </svg>
                        </div>
                        <h4>Exclusive Designs</h4>
                        <p>Limited edition masterpieces, blending royal heritage with modern aesthetics.</p>
                    </div>

                    <div class="feature-box">
                        <div class="icon-wrapper">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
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
        </section>

        <section class="testimonials section-padding">
            <div class="container">
                <h2 class="section-title" style="text-align: center; margin-bottom: 40px;">Voices of Elegance</h2>
                <div class="testimonial-slider">
                    <div class="testimonial-card">
                        <div class="stars">★★★★★</div>
                        <p>"The Banarasi Silk saree I ordered is a masterpiece. The detailing is so intricate, it truly feels like a royal heirloom."</p>
                        <h4>— Ayesha Khan</h4>
                        <span class="location">Mumbai</span>
                    </div>

                    <div class="testimonial-card">
                        <div class="stars">★★★★★</div>
                        <p>"Trinaari's jewellery collection is breathtaking. The Kundan set I bought was the talk of the evening."</p>
                        <h4>— Megha Sharma</h4>
                        <span class="location">Delhi</span>
                    </div>

                    <div class="testimonial-card">
                        <div class="stars">★★★★★</div>
                        <p>"Finally found a brand that understands modern ethnic wear. Will shop again!"</p>
                        <h4>— Priyanshu Singh</h4>
                        <span class="location">Bangalore</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('layouts.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            let currentSlide = 0;

            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }

            setInterval(nextSlide, 5000);
        });
    </script>
</body>
</html>