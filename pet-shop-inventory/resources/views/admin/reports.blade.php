<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Reports</h1>
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Sales Total</div><div class="text-2xl font-semibold">P{{ number_format($sales->sum('total_amount'), 2) }}</div></div>
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Inventory Value</div><div class="text-2xl font-semibold">P{{ number_format($inventoryValue, 2) }}</div></div>
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Low Stock Items</div><div class="text-2xl font-semibold">{{ $lowStock->count() }}</div></div>
        </div>
        <section class="rounded-lg border p-4 dark:border-zinc-700">
            <h2 class="font-semibold">Low Stock Report</h2>
            <div class="mt-3 space-y-2">@forelse($lowStock as $product)<div class="flex justify-between text-sm"><span>{{ $product->name }}</span><span>{{ $product->quantity }} left</span></div>@empty<p class="text-sm text-zinc-500">No low stock products.</p>@endforelse</div>
        </section>
        <section class="rounded-lg border p-4 dark:border-zinc-700">
            <h2 class="font-semibold">Sales Report</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-sm"><thead class="text-left"><tr><th class="py-2">Receipt</th><th>Cashier</th><th>Payment</th><th>Total</th><th>Date</th></tr></thead><tbody>
                    @foreach($sales as $sale)<tr class="border-t dark:border-zinc-700"><td class="py-2">#{{ $sale->id }}</td><td>{{ $sale->user->name }}</td><td>{{ $sale->payment_method }}</td><td>P{{ number_format($sale->total_amount, 2) }}</td><td>{{ $sale->created_at->format('M d, Y h:i A') }}</td></tr>@endforeach
                </tbody></table>
            </div>
        </section>
    </div>
</x-layouts.app>
