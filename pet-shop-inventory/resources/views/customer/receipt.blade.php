<x-layouts.app>
    <div class="mx-auto max-w-xl space-y-6 rounded-lg border border-rose-200 bg-white p-6 shadow-sm">
        <div class="text-center">
            <h1 class="text-2xl font-semibold">Customer Receipt</h1>
            <p class="text-sm text-zinc-700">Receipt #{{ $sale->id }}</p>
        </div>
        @include('shared.flash')

        <div class="text-sm">
            <p>Customer: {{ $sale->user->name }}</p>
            <p>Payment: {{ $sale->payment_method }}</p>
            <p>Date: {{ $sale->created_at->format('M d, Y h:i A') }}</p>
        </div>

        <table class="w-full text-sm">
            <thead class="text-left">
                <tr><th>Item</th><th>Qty</th><th class="text-right">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                    <tr class="border-t">
                        <td class="py-2">{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-right">P{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-between border-t pt-3 text-lg font-semibold">
            <span>Total</span>
            <span>P{{ number_format($sale->total_amount, 2) }}</span>
        </div>

        <section class="rounded-lg bg-rose-50 p-4">
            <h2 class="font-semibold">Reminder Created</h2>
            @foreach($sale->reminders as $reminder)
                <p class="mt-2 text-sm">{{ $reminder->message }}</p>
                <p class="text-sm font-semibold">Due: {{ $reminder->due_at->format('M d, Y') }}</p>
            @endforeach
        </section>

        <a href="{{ route('customer.shop') }}" class="block rounded bg-rose-700 px-4 py-2 text-center text-white">Back to Shop</a>
    </div>
</x-layouts.app>
