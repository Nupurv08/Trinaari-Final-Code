<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PhonePeController extends Controller
{
    public function initiatePayment(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|digits:10',
            'amount' => 'required|numeric',
            'address' => 'required|string',
        ]);

        $merchantId = config('services.phonepe.merchant_id'); 
        $saltKey = config('services.phonepe.salt_key');
        $saltIndex = config('services.phonepe.salt_index', 1);

        $merchantTransactionId = 'TRN' . strtoupper(uniqid());
        $amountInPaise = (int)round($request->amount * 100);

        try {
            $order = Order::create([
                'user_id'         => Auth::id(),
                'merchant_tid'    => $merchantTransactionId,
                'customer_name'   => $request->customer_name,
                'total_amount'    => $request->amount,
                'status'          => 'Pending',
                'address'         => $request->address,
                'payment_method'  => 'PhonePe',
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Database Error: ' . $e->getMessage());
        }

        $callbackUrl = route('payment.callback');

        $payload = [
            'merchantId' => $merchantId,
            'merchantTransactionId' => $merchantTransactionId,
            'merchantUserId' => 'MUID' . Auth::id(),
            'amount' => $amountInPaise,
            'redirectUrl' => $callbackUrl,
            'redirectMode' => 'POST',
            'callbackUrl' => $callbackUrl,
            'mobileNumber' => $request->customer_phone,
            'paymentInstrument' => ['type' => 'PAY_PAGE'],
        ];

        $encode = base64_encode(json_encode($payload));
        $stringToHash = $encode . "/pg/v1/pay" . $saltKey;
        $sha256 = hash('sha256', $stringToHash);
        $finalHeader = $sha256 . '###' . $saltIndex;

        try {
            /** * ✅ FIX: Production URL badal diya gaya hai.
             * Agar hermes fail hota hai, toh standard PG URL ye hota hai.
             */
            $apiUrl = "https://api.phonepe.com/apis/pg/v1/pay";

            $response = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'X-VERIFY'       => $finalHeader,
                'accept'         => 'application/json',
            ])->post($apiUrl, [
                'request' => $encode
            ]);

            $resData = json_decode($response->getBody(), true);

            // Debugging agar status abhi bhi 404 hai
            if ($response->status() !== 200) {
                dd([
                    'Final_URL_Attempt' => $apiUrl,
                    'Status_Code' => $response->status(),
                    'Response' => $resData,
                    'Note' => 'Check if your Merchant ID is live and whitelisted.'
                ]);
            }

            if (isset($resData['success']) && $resData['success'] === true) {
                $url = $resData['data']['instrumentResponse']['redirectInfo']['url'];
                return redirect()->away($url);
            }

            return back()->with('error', 'Gateway Error: ' . ($resData['message'] ?? 'Unable to connect'));

        } catch (\Exception $e) {
            return back()->with('error', 'Connection failed: ' . $e->getMessage());
        }
    }

    public function handleCallback(Request $request)
    {
        $input = $request->all();
        if (isset($input['code']) && $input['code'] === 'PAYMENT_SUCCESS') {
            $order = Order::where('merchant_tid', $input['transactionId'])->first();
            if ($order) {
                $order->update([
                    'status' => 'Success',
                    'transaction_id' => $input['providerReferenceId'] ?? null
                ]);
                session()->forget('cart');
                return view('payment.success', compact('order'));
            }
        }
        return view('payment.failed');
    }
}