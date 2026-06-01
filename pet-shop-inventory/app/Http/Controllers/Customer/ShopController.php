<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function __invoke()
    {
        return view('customer.shop', [
            'products' => Product::where('quantity', '>', 0)->orderBy('name')->get(),
            'pets' => Pet::where('quantity', '>', 0)->orderBy('name')->get(),
            'reminders' => auth()->user()->reminders()->with('product')->where('is_done', false)->latest('due_at')->take(6)->get(),
        ]);
    }

    public function buy(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'string', 'max:255'],
        ]);

        $sale = DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            abort_if($product->quantity < $data['quantity'], 422, "{$product->name} does not have enough stock.");

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'payment_method' => $data['payment_method'],
                'total_amount' => $product->price * $data['quantity'],
            ]);

            $sale->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'price' => $product->price,
            ]);

            $product->decrement('quantity', $data['quantity']);

            $sale->reminders()->create($this->reminderFor($product));

            return $sale;
        });

        return redirect()->route('customer.receipt', $sale)->with('status', 'Purchase completed.');
    }

    public function receipt(Sale $sale)
    {
        abort_unless($sale->user_id === auth()->id() || auth()->user()->hasRole('admin', 'staff'), 403);

        return view('customer.receipt', [
            'sale' => $sale->load(['items.product', 'reminders.product', 'user']),
        ]);
    }

    private function reminderFor(Product $product): array
    {
        $category = strtolower($product->category);

        [$days, $title, $message] = match (true) {
            str_contains($category, 'food') => [30, 'Food restock reminder', 'Check if your pet food supply is running low and restock before it finishes.'],
            str_contains($category, 'hygiene') || str_contains($category, 'litter') => [14, 'Hygiene replacement reminder', 'Replace or replenish hygiene supplies to keep your pet area clean.'],
            str_contains($category, 'groom') || str_contains($category, 'shampoo') => [28, 'Grooming care reminder', 'Schedule grooming or use grooming supplies again to keep your pet clean and healthy.'],
            str_contains($category, 'medicine') || str_contains($category, 'vitamin') => [7, 'Health care reminder', 'Follow the recommended care schedule for this health product.'],
            str_contains($category, 'toy') => [21, 'Toy safety reminder', 'Check the toy for damage and replace it if it is no longer safe.'],
            default => [30, 'Pet care reminder', 'Review this item and check if your pet needs a replacement or follow-up care.'],
        };

        return [
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'title' => $title,
            'message' => "{$product->name}: {$message}",
            'due_at' => now()->addDays($days)->toDateString(),
        ];
    }
}
