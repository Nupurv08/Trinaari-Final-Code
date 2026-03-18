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
        body { background: #fdfbf8; font-family: 'Montserrat', sans-serif; }
        .profile-container { max-width: 800px; margin: 100px auto; background: white; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 8px; }
        .profile-header { text-align: center; margin-bottom: 40px; }
        .profile-header h2 { font-family: 'Playfair Display', serif; color: var(--primary-green); font-size: 2.2rem; }
        .profile-header p { color: var(--gold); letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .input-group { margin-bottom: 20px; }
        .full-width { grid-column: span 2; }
        
        label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--primary-green); text-transform: uppercase; margin-bottom: 8px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 4px; font-family: inherit; box-sizing: border-box; }
        input:focus { border-color: var(--gold); outline: none; }
        
        .btn-update { background: var(--primary-green); color: white; border: none; padding: 15px 40px; cursor: pointer; font-weight: 600; letter-spacing: 1px; transition: 0.3s; margin-top: 20px; }
        .btn-update:hover { background: var(--gold); }
        .status-msg { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; text-align: center; border-radius: 4px; }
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
        <div class="status-msg">Your profile has been updated successfully!</div>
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
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. +91 9876543210">
        </div>

        <div class="input-group">
            <label>Pincode</label>
            <input type="text" name="pincode" value="{{ old('pincode', $user->pincode) }}" placeholder="6-digit code">
        </div>

        <div class="input-group full-width">
            <label>Landmark</label>
            <input type="text" name="landmark" value="{{ old('landmark', $user->landmark) }}" placeholder="Near Temple / Mall etc.">
        </div>

        <div class="input-group full-width">
            <label>Full Address</label>
            <textarea name="address" rows="3" placeholder="House No, Street, City...">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="full-width" style="text-align: center;">
            <button type="submit" class="btn-update">UPDATE PROFILE</button>
        </div>
    </form>
</div>

</body>
</html>