<x-layouts.app>
    <div class="space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold">Shop Page</h1>
                <p class="text-sm text-zinc-700">Buy pet products, view available pets, and track care reminders.</p>
            </div>
            <a href="{{ route('customer.grooming.create') }}" class="rounded bg-zinc-900 px-4 py-2 text-white">Book Grooming</a>
        </div>
        @include('shared.flash')

        <section class="rounded-lg border border-rose-200 bg-white p-4 shadow-sm">
            <h2 class="text-lg font-semibold">My Reminders</h2>
            <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @forelse($reminders as $reminder)
                    <div class="rounded border border-rose-100 bg-rose-50 p-3">
                        <p class="font-semibold">{{ $reminder->title }}</p>
                        <p class="text-sm text-rose-900">{{ $reminder->message }}</p>
                        <p class="mt-2 text-sm font-semibold">Due: {{ $reminder->due_at->format('M d, Y') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-700">No reminders yet. Buy an item to generate one automatically.</p>
                @endforelse
            </div>
        </section>

        <section class="space-y-3">
            <h2 class="text-lg font-semibold">Products</h2>
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach($products as $product)
                    <article class="rounded-lg border border-rose-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 h-32 rounded bg-rose-100">@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full rounded object-cover" alt="{{ $product->name }}">@endif</div>
                        <h3 class="font-semibold">{{ $product->name }}</h3>
                        <p class="text-sm text-zinc-700">{{ $product->category }}</p>
                        <p class="font-semibold">P{{ number_format($product->price, 2) }}</p>
                        <p class="text-sm text-zinc-700">{{ $product->quantity }} in stock</p>
                        <form method="POST" action="{{ route('customer.buy') }}" class="mt-3 grid gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="grid grid-cols-2 gap-2">
                                <input name="quantity" type="number" min="1" max="{{ $product->quantity }}" value="1" class="rounded border p-2 text-black" required>
                                <select name="payment_method" class="rounded border p-2 text-black" required>
                                    <option value="Cash">Cash</option>
                                    <option value="GCash">GCash</option>
                                    <option value="Card">Card</option>
                                </select>
                            </div>
                            <button class="rounded bg-rose-700 px-3 py-2 text-white">Buy Now</button>
                        </form>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="space-y-3">
            <h2 class="text-lg font-semibold">Pets</h2>
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach($pets as $pet)
                    <article class="rounded-lg border border-rose-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 h-32 rounded bg-rose-100">@if($pet->image)<img src="{{ asset('storage/'.$pet->image) }}" class="h-full w-full rounded object-cover" alt="{{ $pet->name }}">@endif</div>
                        <h3 class="font-semibold">{{ $pet->name }}</h3>
                        <p class="text-sm text-zinc-700">{{ $pet->breed }}</p>
                        <p>P{{ number_format($pet->price, 2) }}</p>
                        <p class="text-sm text-zinc-700">Ask staff for adoption purchase assistance.</p>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
