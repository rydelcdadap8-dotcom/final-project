<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Product Management</h1>
        @include('shared.flash')

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="grid gap-3 rounded-lg border p-4 md:grid-cols-3 dark:border-zinc-700">
            @csrf
            <input name="name" placeholder="Product name" class="rounded border p-2 text-black" required>
            <input name="category" placeholder="Category" class="rounded border p-2 text-black" required>
            <select name="supplier_id" class="rounded border p-2 text-black"><option value="">No supplier</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select>
            <input name="price" type="number" step="0.01" min="0" placeholder="Price" class="rounded border p-2 text-black" required>
            <input name="quantity" type="number" min="0" placeholder="Quantity" class="rounded border p-2 text-black" required>
            <input name="image" type="file" accept="image/*" class="rounded border p-2">
            <button class="rounded bg-zinc-900 px-4 py-2 text-white md:col-span-3">Add Product</button>
        </form>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($products as $product)
                <article class="rounded-lg border p-4 dark:border-zinc-700">
                    <div class="flex gap-3">
                        <div class="h-20 w-20 rounded bg-zinc-100 dark:bg-zinc-800">
                            @if($product->image)<img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full rounded object-cover" alt="{{ $product->name }}">@endif
                        </div>
                        <div>
                            <h2 class="font-semibold">{{ $product->name }}</h2>
                            <p class="text-sm text-zinc-500">{{ $product->category }} @if($product->supplier) - {{ $product->supplier->name }} @endif</p>
                            <p class="text-sm">P{{ number_format($product->price, 2) }} - {{ $product->quantity }} in stock</p>
                            @if($product->quantity <= 5)<span class="text-sm font-semibold text-amber-600">Low stock</span>@endif
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="mt-4 grid gap-2">
                        @csrf @method('PATCH')
                        <input name="name" value="{{ $product->name }}" class="rounded border p-2 text-black">
                        <input name="category" value="{{ $product->category }}" class="rounded border p-2 text-black">
                        <select name="supplier_id" class="rounded border p-2 text-black"><option value="">No supplier</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected($product->supplier_id === $supplier->id)>{{ $supplier->name }}</option>@endforeach</select>
                        <div class="grid grid-cols-2 gap-2"><input name="price" type="number" step="0.01" min="0" value="{{ $product->price }}" class="rounded border p-2 text-black"><input name="quantity" type="number" min="0" value="{{ $product->quantity }}" class="rounded border p-2 text-black"></div>
                        <input name="image" type="file" accept="image/*" class="rounded border p-2">
                        <button class="rounded bg-zinc-800 px-3 py-2 text-white">Save Product</button>
                    </form>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-2">@csrf @method('DELETE')<button class="w-full rounded bg-red-600 px-3 py-2 text-white">Delete</button></form>
                </article>
            @endforeach
        </div>
        {{ $products->links() }}
    </div>
</x-layouts.app>
