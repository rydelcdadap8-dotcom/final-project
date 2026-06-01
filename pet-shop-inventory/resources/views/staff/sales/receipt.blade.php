<x-layouts.app>
    <div class="mx-auto max-w-xl space-y-6 rounded-lg border p-6 dark:border-zinc-700">
        <div class="text-center"><h1 class="text-2xl font-semibold">Pet Shop Receipt</h1><p class="text-sm text-zinc-500">Receipt #{{ $sale->id }}</p></div>
        @include('shared.flash')
        <div class="text-sm"><p>Cashier: {{ $sale->user->name }}</p><p>Payment: {{ $sale->payment_method }}</p><p>Date: {{ $sale->created_at->format('M d, Y h:i A') }}</p></div>
        <table class="w-full text-sm"><thead class="text-left"><tr><th>Item</th><th>Qty</th><th class="text-right">Subtotal</th></tr></thead><tbody>
            @foreach($sale->items as $item)<tr class="border-t dark:border-zinc-700"><td class="py-2">{{ $item->product->name }}</td><td>{{ $item->quantity }}</td><td class="text-right">P{{ number_format($item->price * $item->quantity, 2) }}</td></tr>@endforeach
        </tbody></table>
        <div class="flex justify-between border-t pt-3 text-lg font-semibold dark:border-zinc-700"><span>Total</span><span>P{{ number_format($sale->total_amount, 2) }}</span></div>
        <a href="{{ route('staff.sales.index') }}" class="block rounded bg-zinc-900 px-4 py-2 text-center text-white">Back to Sales</a>
    </div>
</x-layouts.app>
