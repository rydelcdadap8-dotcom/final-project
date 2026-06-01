<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;

class ReportController extends Controller
{
    public function __invoke()
    {
        return view('admin.reports', [
            'sales' => Sale::with(['user', 'items.product'])->latest()->get(),
            'inventoryValue' => Product::selectRaw('sum(price * quantity) as value')->value('value') ?? 0,
            'lowStock' => Product::where('quantity', '<=', 5)->orderBy('quantity')->get(),
        ]);
    }
}
