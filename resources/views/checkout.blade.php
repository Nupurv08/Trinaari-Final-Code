@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    nav, .navbar, footer { display: none !important; }
    :root { --trinaari-dark: #003d29; --trinaari-gold: #d4c19d; }
    body { background-color: #f8fafa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .checkout-container { margin-top: 50px; margin-bottom: 70px; }
    .checkout-card { border: none; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: #fff; }
    .card-header-title { color: var(--trinaari-dark); font-weight: bold; text-transform: uppercase; letter-spacing: 1px; padding: 20px; border-bottom: 1px solid #eee; }
    .form-control { border-radius: 2px; border: 1px solid #ddd; padding: 12px; font-size: 0.9rem; }
    .form-control:focus { border-color: var(--trinaari-dark); box-shadow: none; }
    .form-label { font-weight: 600; font-size: 0.75rem; color: #555; margin-bottom: 5px; }
    .btn-trinaari { background-color: var(--trinaari-dark); color: #fff; border: none; padding: 15px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; transition: 0.3s; width: 100%; border-radius: 4px; }
    .btn-trinaari:hover { background-color: #00291c; color: var(--trinaari-gold); }
    .phonepe-box { border: 1px solid #eee; padding: 15px; margin-bottom: 20px; background: #fafafa; border-radius: 4px; }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; }
    .total-amount { color: var(--trinaari-dark); font-size: 1.4rem; font-weight: 800; }
    .item-thumbnail { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
    .error-alert { background-color: #fff5f5; border-left: 4px solid #fc8181; color: #c53030; padding: 15px; margin-bottom: 25px; border-radius: 4px; }
</style>

<div class="container checkout-container">
    
    {{-- ✅ 1. Validation Errors Display --}}
    @if ($errors->any())
        <div class="error-alert shadow-sm">
            <h6 class="fw-bold"><i class="fas fa-exclamation-circle me-2"></i> Please fix the following:</h6>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ 2. Flash Messages (Success/Error) --}}
    @if(session('error'))
        <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif

    <form action="{{ route('payment.execute') }}" method="POST" id="checkoutForm">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="checkout-card">
                    <div class="card-header-title"><i class="fas fa-truck me-2"></i> Shipping Details</div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label text-uppercase">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Enter recipient name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-uppercase">Phone Number</label>
                                <input type="text" name="customer_phone" class="form-control" placeholder="10 Digit Mobile Number" value="{{ old('customer_phone') }}" required pattern="[0-9]{10}" title="Please enter 10 digit mobile number">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-uppercase">Email (Optional)</label>
                                <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email', auth()->user()->email ?? '') }}">
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label text-uppercase">Shipping Address</label>
                            <textarea name="address" class="form-control" rows="4" placeholder="House No, Street, Landmark, Pincode" required>{{ old('address') }}</textarea>
                        </div>
                        
                        {{-- hidden amount field --}}
                        <input type="hidden" name="amount" value="{{ $totalAmount }}">
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="checkout-card">
                    <div class="card-header-title"><i class="fas fa-shopping-bag me-2"></i> Order Summary</div>
                    <div class="card-body p-4">
                        
                        @foreach($cart as $key => $item)
                        <div class="summary-row align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/'.$item['folder'].'/'.$item['image']) }}" class="item-thumbnail me-2">
                                <div>
                                    <div class="small fw-bold text-truncate" style="max-width: 150px;">{{ $item['name'] }}</div>
                                    <div class="small text-muted">Qty: {{ $item['quantity'] }}</div>
                                </div>
                            </div>
                            <span class="small fw-bold">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                        @endforeach

                        <hr class="my-3">

                        <div class="summary-row">
                            <span class="text-muted">Subtotal</span>
                            <strong>₹{{ number_format($totalAmount, 2) }}</strong>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Delivery</span>
                            <span class="text-success fw-bold">FREE</span>
                        </div>
                        <hr class="my-3">
                        <div class="summary-row mb-4">
                            <span class="h6 fw-bold">Total Payable</span>
                            <span class="total-amount">₹{{ number_format($totalAmount, 2) }}</span>
                        </div>

                        <div class="phonepe-box text-center">
                            <small class="d-block text-muted mb-2 text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Secure Payment via</small>
                            <img src="https://www.phonepe.com/webstatic/8044/static/90082833075253818e5968f645a27891/97693/phonepe-logo.png" alt="PhonePe Logo" style="height: 30px; width: auto; object-fit: contain;">
                        </div>

                        <button type="submit" class="btn btn-trinaari shadow-sm" id="payBtn">
                            <span id="btnText">Proceed to Payment <i class="fas fa-arrow-right ms-2"></i></span>
                            <span id="btnLoader" class="d-none"><i class="fas fa-spinner fa-spin me-2"></i> Processing...</span>
                        </button>
                        
                        <div class="mt-4 text-center">
                            <small class="text-muted"><i class="fas fa-lock me-1"></i> 100% Safe & Secure Payments</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Button click par loading state dikhane ke liye
    document.getElementById('checkoutForm').onsubmit = function() {
        document.getElementById('payBtn').disabled = true;
        document.getElementById('btnText').classList.add('d-none');
        document.getElementById('btnLoader').classList.remove('d-none');
    };
</script>
@endsection