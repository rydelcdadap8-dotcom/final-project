<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Pet;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'users' => User::count(),
            'products' => Product::count(),
            'pets' => Pet::count(),
            'salesTotal' => Sale::sum('total_amount'),
            'lowStock' => Product::where('quantity', '<=', 5)->latest()->get(),
            'recentSales' => Sale::with('user')->latest()->take(5)->get(),
        ]);
    }
}
