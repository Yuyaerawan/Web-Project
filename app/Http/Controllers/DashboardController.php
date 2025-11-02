<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika yang login adalah Admin → arahkan ke dashboard admin
        if ($user->role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        // Jika yang login adalah User → tampilkan dashboard frontpage
        $latestProducts = Product::latest()->take(4)->get();
        $latestPromos = Promo::latest()->take(3)->get();

        return view('frontpage.dashboard', compact('user', 'latestProducts', 'latestPromos'));
    }
}
