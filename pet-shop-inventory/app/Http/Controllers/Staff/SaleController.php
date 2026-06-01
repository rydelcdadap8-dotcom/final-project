<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return view('staff.sales.index', [
            'sales' => Sale::with(['user', 'items.product'])->latest()->paginate(10),
            'products' => Product::where('quantity', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'items' => collect($request->input('items', []))
                ->filter(fn ($item) => filled($item['product_id'] ?? null) && filled($item['quantity'] ?? null))
                ->values()
                ->all(),
        ]);

        $data = $request->validate([
            'payment_method' => ['required', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $sale = DB::transaction(function () use ($data) {
            $sale = Sale::create([
                'user_id' => auth()->id(),
                'payment_method' => $data['payment_method'],
                'total_amount' => 0,
            ]);

            $total = 0;
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                abort_if($product->quantity < $item['quantity'], 422, "{$product->name} does not have enough stock.");

                $product->decrement('quantity', $item['quantity']);
                $lineTotal = $product->price * $item['quantity'];
                $total += $lineTotal;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }

            $sale->update(['total_amount' => $total]);

            return $sale;
        });

        return redirect()->route('staff.sales.receipt', $sale)->with('status', 'Sale completed.');
    }

    public function receipt(Sale $sale)
    {
        return view('staff.sales.receipt', ['sale' => $sale->load(['user', 'items.product'])]);
    }
}
