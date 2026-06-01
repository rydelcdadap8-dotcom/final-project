<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Process Sales</h1>
        @include('shared.flash')
        <form method="POST" action="{{ route('staff.sales.store') }}" class="space-y-3 rounded-lg border p-4 dark:border-zinc-700">
            @csrf
            <div class="grid gap-3 md:grid-cols-3">
                <select name="payment_method" class="rounded border p-2 text-black" required><option value="Cash">Cash</option><option value="GCash">GCash</option><option value="Card">Card</option></select>
                @for($i = 0; $i < 3; $i++)
                    <div class="grid grid-cols-3 gap-2">
                        <select name="items[{{ $i }}][product_id]" class="col-span-2 rounded border p-2 text-black" @if($i === 0) required @endif>
                            <option value="">Product</option>
                            @foreach($products as $product)<option value="{{ $product->id }}">{{ $product->name }} ({{ $product->quantity }})</option>@endforeach
                        </select>
                        <input name="items[{{ $i }}][quantity]" type="number" min="1" placeholder="Qty" class="rounded border p-2 text-black" @if($i === 0) required @endif>
                    </div>
                @endfor
            </div>
            <button class="rounded bg-zinc-900 px-4 py-2 text-white">Complete Sale</button>
        </form>

        <section class="rounded-lg border p-4 dark:border-zinc-700">
            <h2 class="font-semibold">Transactions</h2>
            <div class="mt-3 space-y-2">
                @foreach($sales as $sale)
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t py-2 text-sm dark:border-zinc-700">
                        <span>#{{ $sale->id }} - {{ $sale->user->name }} - {{ $sale->created_at->format('M d, Y h:i A') }}</span>
                        <span>P{{ number_format($sale->total_amount, 2) }} <a class="ml-3 underline" href="{{ route('staff.sales.receipt', $sale) }}">Receipt</a></span>
                    </div>
                @endforeach
            </div>
        </section>
        {{ $sales->links() }}
    </div>
</x-layouts.app>
