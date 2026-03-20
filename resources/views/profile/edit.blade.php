<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Trinaari</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-green: #073327; --gold: #C5A059; }
        body { background: #fdfbf8; font-family: 'Montserrat', sans-serif; margin: 0; padding: 0; }
        
        .profile-container { max-width: 900px; margin: 150px auto 80px; background: white; padding: 50px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border-radius: 4px; border: 1px solid #f1ece4; }
        .profile-header { text-align: center; margin-bottom: 40px; }
        .profile-header h2 { font-family: 'Playfair Display', serif; color: var(--primary-green); font-size: 2.5rem; margin-top: 10px; }
        .profile-header p { color: var(--gold); letter-spacing: 3px; text-transform: uppercase; font-size: 0.75rem; font-weight: 600; margin: 0; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        .input-group { margin-bottom: 5px; }
        .full-width { grid-column: span 2; }
        
        label { display: block; font-size: 0.7rem; font-weight: 700; color: #888; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 1px; }
        input, textarea { width: 100%; padding: 14px; border: 1px solid #eee; border-radius: 0; font-family: inherit; box-sizing: border-box; background: #fafafa; transition: 0.3s; }
        input:focus, textarea:focus { border-color: var(--gold); outline: none; background: #fff; box-shadow: 0 0 10px rgba(197, 160, 89, 0.1); }
        
        .btn-update { background: var(--primary-green); color: white; border: none; padding: 18px 50px; cursor: pointer; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; transition: 0.3s; margin-top: 20px; width: 100%; }
        .btn-update:hover { background: var(--gold); transform: translateY(-2px); }
        
        .status-msg { background: #073327; color: #C5A059; padding: 15px; margin-bottom: 30px; text-align: center; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px; }

        /* Orders Table Styles */
        .orders-section { margin-top: 80px; border-top: 1px solid #f1ece4; padding-top: 50px; }
        .order-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .order-table th { text-align: left; padding: 15px; background: #f9f9f9; color: #888; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #eee; }
        .order-table td { padding: 20px 15px; border-bottom: 1px solid #f1ece4; font-size: 0.9rem; color: #333; }
        .order-id { font-weight: 600; color: var(--primary-green); }
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-delivered { background: #d4edda; color: #155724; }
        
        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }
    </style>
</head>
<body>

@include('layouts.header')

<div class="profile-container">
    <div class="profile-header">
        <p>Royal Membership</p>
        <h2>My Profile Details</h2>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="status-msg">PROFILE UPDATED SUCCESSFULLY ✨</div>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="form-grid">
        @csrf
        @method('patch')

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="input-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 00000 00000">
        </div>

        <div class="input-group">
            <label>Pincode</label>
            <input type="text" name="pincode" value="{{ old('pincode', $user->pincode) }}" placeholder="e.g. 826001">
        </div>

        <div class="input-group full-width">
            <label>Landmark</label>
            <input type="text" name="landmark" value="{{ old('landmark', $user->landmark) }}" placeholder="Near City Center / Bank etc.">
        </div>

        <div class="input-group full-width">
            <label>Full Address</label>
            <textarea name="address" rows="3" placeholder="House No, Street, Locality...">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="full-width">
            <button type="submit" class="btn-update">SAVE CHANGES</button>
        </div>
    </form>

    <div class="orders-section">
        <div class="profile-header">
            <p>Purchase History</p>
            <h2 style="font-size: 2rem;">My Orders</h2>
        </div>

        @if($orders && $orders->count() > 0)
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="order-id">#{{ $order->id }}</td>
                        <td>{{ date('d M, Y', strtotime($order->created_at)) }}</td>
                        <td style="font-weight: 600;">₹ {{ number_format($order->total_amount ?? 0) }}</td>
                        <td>
                            <span class="status-badge {{ $order->status == 'delivered' ? 'status-delivered' : 'status-pending' }}">
                                {{ $order->status ?? 'Processing' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 40px; border: 1px dashed #ddd; margin-top: 20px;">
                <p style="color: #999; font-style: italic; font-size: 0.9rem;">You haven't placed any orders yet.</p>
                <a href="{{ url('/') }}" style="color: var(--gold); text-decoration: none; font-weight: 600; font-size: 0.8rem; border-bottom: 1px solid;">BROWSE COLLECTION</a>
            </div>
        @endif
    </div>
</div>

@include('layouts.footer')

</body>
</html>