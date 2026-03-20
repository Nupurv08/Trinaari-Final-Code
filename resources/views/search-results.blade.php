<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Cormorant+Garamond:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* Global Font Fix */
        header, nav, body, .nav-link { font-family: 'Montserrat', sans-serif !important; }
        
        .search-page-container { padding: 40px 20px; max-width: 1200px; margin: 0 auto; min-height: 80vh; }
        
        /* Dedicated Search Box for this page */
        .inline-search-box {
            max-width: 500px; margin: 0 auto 50px; position: relative;
            display: flex; align-items: center; border-bottom: 2px solid #c5a059;
        }
        .inline-search-box input {
            width: 100%; border: none; padding: 10px; outline: none;
            font-family: 'Montserrat', sans-serif; font-size: 1rem; background: transparent;
        }
        .inline-search-box button {
            background: none; border: none; color: #003d2b; cursor: pointer; padding: 10px;
        }

        /* Product Cards */
        .results-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .p-card { background: #fff; border: 1px solid #f2f2f2; transition: 0.4s; text-align: center; overflow: hidden; }
        .p-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05); border-color: #c5a059; }
        
        /* Navbar Search Manual Fix */
        #header-search-manual {
            border: none; border-bottom: 1px solid #c5a059; width: 0; opacity: 0;
            transition: 0.4s; outline: none; padding: 2px 5px;
        }
        #header-search-manual.active { width: 180px; opacity: 1; }
    </style>

    <div class="search-page-container">
        <form action="{{ route('search') }}" method="GET" class="inline-search-box">
            <input type="text" name="query" placeholder="Search again..." value="{{ $query }}">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>

        <div style="text-align: center; margin-bottom: 40px;">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 3rem; color: #003d2b; margin: 0;">
                Results for: <span style="color: #c5a059; font-style: italic;">"{{ $query }}"</span>
            </h2>
            <p style="color: #888; letter-spacing: 2px; text-transform: uppercase; font-size: 0.7rem; font-weight: 700; margin-top: 10px;">
                TRINAARI CURATED {{ count($results) }} MASTERPIECES
            </p>
        </div>

        <div class="results-grid">
            @forelse($results as $product)
                <div class="p-card">
                    <a href="{{ url('/product/' . $product['id']) }}" style="text-decoration: none; color: inherit;">
                        <div style="height: 400px; overflow: hidden; background: #f9f9f9;">
                            <img src="{{ asset('images/' . $product['folder'] . '/' . $product['image']) }}" 
                                 style="width: 100%; height: 100%; object-fit: cover;"
                                 onerror="this.src='https://placehold.co/400x500?text=Trinaari'">
                        </div>
                        <div style="padding: 20px;">
                            <small style="color: #c5a059; font-size: 10px; letter-spacing: 2px; font-weight: 700;">{{ strtoupper($product['category']) }}</small>
                            <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #003d2b; margin: 8px 0;">{{ $product['name'] }}</h4>
                            <p style="font-weight: 700; font-family: 'Montserrat', sans-serif;">₹{{ number_format((float)$product['price']) }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div style="grid-column: 1/-1; text-align: center; padding: 60px 0;">
                    <p style="color: #999; font-family: 'Montserrat', sans-serif;">No products found matching your criteria.</p>
                    <a href="{{ url('/') }}" style="color: #c5a059; font-weight: 700; text-decoration: none; border-bottom: 1px solid;">BROWSE COLLECTIONS</a>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hum dhoondhenge kisi bhi button ko jiske andar search icon ho
            const allButtons = document.querySelectorAll('header button, header a');
            const allInputs = document.querySelectorAll('header input');
            
            let searchBtn = null;
            let searchInput = null;

            // Target search button
            allButtons.forEach(btn => {
                if(btn.innerHTML.includes('fa-search') || btn.innerText.toLowerCase().includes('search')) {
                    searchBtn = btn;
                }
            });

            // Target search input
            allInputs.forEach(input => {
                if(input.name === 'query' || input.placeholder.toLowerCase().includes('search')) {
                    searchInput = input;
                }
            });

            if (searchBtn && searchInput) {
                searchInput.id = "header-search-manual"; // Force ID
                
                searchBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (searchInput.classList.contains('active')) {
                        if (searchInput.value.trim() !== "") {
                            searchInput.closest('form').submit();
                        } else {
                            searchInput.classList.remove('active');
                        }
                    } else {
                        searchInput.classList.add('active');
                        searchInput.focus();
                    }
                });
            }
        });
    </script>

    @include('layouts.footer')
</x-app-layout>