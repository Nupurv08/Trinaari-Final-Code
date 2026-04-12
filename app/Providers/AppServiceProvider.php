<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Zaroori line
use Illuminate\Support\Facades\Auth; // Zaroori line
use Illuminate\Support\Facades\DB;   // Zaroori line

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Is logic se $cartCount variable har blade file mein chalne lagega
        View::composer('*', function ($view) {
            $cartCount = 0;

            if (Auth::check()) {
                // Agar user login hai, toh database se quantity ka sum nikalein
                $cartCount = DB::table('cart')
                                ->where('user_id', Auth::id())
                                ->sum('quantity');
            } else {
                // Agar guest hai, toh session se total quantity count karein
                $cart = session()->get('cart', []);
                foreach($cart as $item) {
                    $cartCount += (isset($item['quantity']) ? $item['quantity'] : 1);
                }
            }

            // Variable ko sabhi views (Header samet) ke saath share karein
            $view->with('cartCount', $cartCount);
        });
    }
}