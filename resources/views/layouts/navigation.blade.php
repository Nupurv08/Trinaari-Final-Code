<nav x-data="{ open: false }" style="background-color: #ffffff; border-bottom: 1px solid #f0f0f0; position: sticky; top: 0; z-index: 50; width: 100%;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; height: 90px;">
            
            <div style="display: flex; align-items: center; flex: 1;">
                <a href="{{ route('home') }}" style="display: flex; align-items: center; text-decoration: none;">
                    <img src="{{ asset('images/logo.png') }}" alt="Trinaari" style="height: 55px; width: auto;" onerror="this.style.display='none'">
                    <div style="margin-left: 15px;">
                        <span style="font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 700; color: #003d2b; letter-spacing: 3px; line-height: 1; display: block;">TRINAARI</span>
                        <p style="font-family: 'Montserrat', sans-serif; font-size: 0.65rem; color: #b08d57; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 5px; margin-bottom: 0;">Where Style Meets Comfort</p>
                    </div>
                </a>
            </div>

            <div style="display: flex; align-items: center; justify-content: center; flex: 2;">
                <a href="{{ route('home') }}" style="text-decoration: none; margin: 0 35px; text-transform: uppercase; font-size: 13px; font-weight: 700; letter-spacing: 2px; color: #003d2b; font-family: 'Montserrat', sans-serif;">HOME</a>
                
                <div class="relative group" style="position: relative; display: inline-block; margin: 0 35px;">
                    <button style="background: none; border: none; cursor: pointer; text-transform: uppercase; font-size: 13px; font-weight: 700; letter-spacing: 2px; color: #003d2b; font-family: 'Montserrat', sans-serif;">
                        CATEGORIES
                    </button>
                    {{-- Luxury Dropdown with Fixed Font --}}
                    <div class="absolute hidden group-hover:block" style="position: absolute; top: 100%; left: 0; background: #fff; border: 1px solid #eee; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 15px 0; min-width: 180px; z-index: 100;">
                        <a href="{{ route('category.sarees') }}" style="display: block; padding: 12px 25px; text-decoration: none; font-size: 12px; font-weight: 700; color: #003d2b; text-transform: uppercase; letter-spacing: 1.5px; font-family: 'Montserrat', sans-serif;">Sarees</a>
                        <a href="{{ route('category.jewellery') }}" style="display: block; padding: 12px 25px; text-decoration: none; font-size: 12px; font-weight: 700; color: #003d2b; text-transform: uppercase; letter-spacing: 1.5px; font-family: 'Montserrat', sans-serif;">Jewellery</a>
                    </div>
                </div>

                <a href="{{ route('whats.new') }}" style="text-decoration: none; margin: 0 35px; text-transform: uppercase; font-size: 13px; font-weight: 700; letter-spacing: 2px; color: #003d2b; font-family: 'Montserrat', sans-serif;">WHAT'S NEW</a>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; flex: 1;">
                
                {{-- Search Icon --}}
                <a href="{{ route('search') }}" style="color: #003d2b; padding: 0 20px; text-decoration: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="height: 22px; width: 22px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </a>

                @auth
                    <div style="padding: 0 20px;">
                        <span style="font-size: 12px; font-weight: 700; letter-spacing: 1.5px; color: #003d2b; text-transform: uppercase; font-family: 'Montserrat', sans-serif;">{{ Auth::user()->name }}</span>
                    </div>
                @else
                    <a href="{{ route('login') }}" style="text-decoration: none; padding: 0 20px; text-transform: uppercase; font-size: 12px; font-weight: 700; letter-spacing: 1.5px; color: #003d2b; font-family: 'Montserrat', sans-serif;">LOGIN</a>
                    <a href="{{ route('register') }}" style="text-decoration: none; padding: 0 20px; text-transform: uppercase; font-size: 12px; font-weight: 700; letter-spacing: 1.5px; color: #003d2b; font-family: 'Montserrat', sans-serif;">REGISTER</a>
                @endauth

                {{-- Shopping Bag --}}
                <a href="{{ route('wishlist.index') }}" style="color: #003d2b; padding-left: 20px; text-decoration: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="height: 26px; width: 26px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </a>
            </div>

        </div>
    </div>
</nav>

<style>
    /* For Hover Dropdown */
    .group:hover .group-hover\:block { display: block !important; }
    /* Ensure fonts are loaded */
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Montserrat:wght@600;700&display=swap');
</style>