<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        return view('staff.inventory', [
            'search' => $search,
            'products' => Product::with('supplier')
                ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%"))
                ->orderBy('name')
                ->paginate(12)
                ->withQueryString(),
        ]);
    }
}
