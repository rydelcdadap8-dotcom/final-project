<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Search Inventory</h1>
        <form method="GET" class="flex gap-2">
            <input name="search" value="{{ $search }}" placeholder="Search product or category" class="w-full rounded border p-2 text-black">
            <button class="rounded bg-zinc-900 px-4 py-2 text-white">Search</button>
        </form>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($products as $product)
                <article class="rounded-lg border p-4 dark:border-zinc-700">
                    <h2 class="font-semibold">{{ $product->name }}</h2>
                    <p class="text-sm text-zinc-500">{{ $product->category }} @if($product->supplier) - {{ $product->supplier->name }} @endif</p>
                    <p>P{{ number_format($product->price, 2) }}</p>
                    <p class="{{ $product->quantity <= 5 ? 'font-semibold text-amber-600' : '' }}">{{ $product->quantity }} in stock</p>
                </article>
            @endforeach
        </div>
        {{ $products->links() }}
    </div>
</x-layouts.app>
