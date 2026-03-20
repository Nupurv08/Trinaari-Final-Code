<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB; // DB use karne ke liye add kiya
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form with order history.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // User ke orders fetch kar rahe hain (Agar orders table exist karti hai)
        // Agar table ka naam alag hai toh use change kar lein
        try {
            $orders = DB::table('orders')
                        ->where('user_id', $user->id)
                        ->orderBy('created_at', 'desc')
                        ->get();
        } catch (\Exception $e) {
            $orders = collect(); // Agar table nahi hai toh khali collection bhejenge
        }

        return view('profile.edit', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Validation: Address fields ko bhi validate kar rahe hain
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:15'],
            'pincode' => ['nullable', 'string', 'max:10'],
        ]);

        // Mass assignment using fill
        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'landmark' => $request->landmark,
            'pincode' => $request->pincode,
        ]);

        // Agar email change hua hai toh verification reset karein
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}