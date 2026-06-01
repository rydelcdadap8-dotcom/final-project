<x-layouts.app>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-900 dark:text-white">Admin Dashboard</h1>
            <p class="text-sm text-zinc-600 dark:text-zinc-300">Full system access for users, stock, sales, suppliers, and reports.</p>
        </div>

        @if($lowStock->isNotEmpty())
            <div class="rounded-lg border border-amber-300 bg-amber-50 p-4 text-amber-900">
                <strong>Stock alert:</strong> {{ $lowStock->count() }} product(s) have 5 or fewer items left.
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Users</div><div class="text-3xl font-semibold">{{ $users }}</div></div>
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Products</div><div class="text-3xl font-semibold">{{ $products }}</div></div>
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Pets</div><div class="text-3xl font-semibold">{{ $pets }}</div></div>
            <div class="rounded-lg border p-4 dark:border-zinc-700"><div class="text-sm">Sales</div><div class="text-3xl font-semibold">P{{ number_format($salesTotal, 2) }}</div></div>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="rounded-lg border p-4 dark:border-zinc-700">
                <h2 class="font-semibold">Low Stock</h2>
                <div class="mt-3 space-y-2">
                    @forelse($lowStock as $product)
                        <div class="flex justify-between text-sm"><span>{{ $product->name }}</span><span>{{ $product->quantity }} left</span></div>
                    @empty
                        <p class="text-sm text-zinc-500">No low stock products.</p>
                    @endforelse
                </div>
            </section>
            <section class="rounded-lg border p-4 dark:border-zinc-700">
                <h2 class="font-semibold">Recent Sales</h2>
                <div class="mt-3 space-y-2">
                    @forelse($recentSales as $sale)
                        <div class="flex justify-between text-sm"><span>#{{ $sale->id }} by {{ $sale->user->name }}</span><span>P{{ number_format($sale->total_amount, 2) }}</span></div>
                    @empty
                        <p class="text-sm text-zinc-500">No sales recorded yet.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
