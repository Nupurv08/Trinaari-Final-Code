<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Cormorant+Garamond:wght@400;600;700&display=swap" rel="stylesheet">

    <div class="container" style="margin-top: 50px; padding: 40px 20px; min-height: 75vh; font-family: 'Montserrat', sans-serif;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <span style="color: #c5a059; letter-spacing: 2px; font-size: 11px; font-weight: 700; text-transform: uppercase;">Royal Membership</span>
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 3.2rem; color: #003d2b; margin-top: 10px;">My Orders</h2>
            <div style="width: 60px; height: 2px; background: #c5a059; margin: 15px auto;"></div>
        </div>

        <div style="max-width: 1100px; margin: 0 auto; background: #ffffff; border: 1px solid #f2f2f2; padding: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
            
            @if($orders->isEmpty())
                <div style="text-align: center; padding: 80px 20px;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; color: #003d2b;">Your Order History is Empty</h3>
                    <p style="color: #888; margin-bottom: 25px;">Start your royal journey with our latest collections.</p>
                    <a href="{{ url('/') }}" style="display: inline-block; padding: 12px 30px; border: 1px solid #c5a059; color: #003d2b; text-decoration: none; font-size: 11px; letter-spacing: 2px; font-weight: 700;">BROWSE COLLECTIONS</a>
                </div>
            @else
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 700px;">
                        <thead>
                            <tr style="background: #fafafa; border-bottom: 2px solid #f2f2f2;">
                                <th style="padding: 20px; font-weight: 700; font-size: 12px; color: #003d2b; text-transform: uppercase; letter-spacing: 1px;">Order ID</th>
                                <th style="padding: 20px; font-weight: 700; font-size: 12px; color: #003d2b; text-transform: uppercase; letter-spacing: 1px;">Date</th>
                                <th style="padding: 20px; font-weight: 700; font-size: 12px; color: #003d2b; text-transform: uppercase; letter-spacing: 1px;">Status</th>
                                <th style="padding: 20px; font-weight: 700; font-size: 12px; color: #003d2b; text-transform: uppercase; letter-spacing: 1px;">Total Amount</th>
                                <th style="padding: 20px; font-weight: 700; font-size: 12px; color: #003d2b; text-transform: uppercase; letter-spacing: 1px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr style="border-bottom: 1px solid #f9f9f9;">
                                    <td style="padding: 20px; font-weight: 600; color: #333;">#{{ $order->id }}</td>
                                    <td style="padding: 20px; color: #666;">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td style="padding: 20px;">
                                        <span style="display: inline-block; padding: 5px 12px; border-radius: 50px; font-size: 10px; font-weight: 700; text-transform: uppercase;
                                            background: #f4f4f4; color: #666;">
                                            {{ $order->status ?? 'Processing' }}
                                        </span>
                                    </td>
                                    <td style="padding: 20px; font-weight: 700; color: #003d2b;">₹{{ number_format($order->total_price ?? 0) }}</td>
                                    <td style="padding: 20px;">
                                        <a href="#" style="color: #c5a059; text-decoration: none; font-size: 11px; font-weight: 700; border-bottom: 1px solid #c5a059;">DETAILS</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>