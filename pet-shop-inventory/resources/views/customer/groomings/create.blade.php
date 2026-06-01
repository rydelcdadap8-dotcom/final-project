<x-layouts.app>
    <div class="mx-auto max-w-xl space-y-6">
        <h1 class="text-2xl font-semibold">Book Grooming</h1>
        @include('shared.flash')
        <form method="POST" action="{{ route('customer.grooming.store') }}" class="grid gap-3 rounded-lg border p-4 dark:border-zinc-700">
            @csrf
            <input name="customer_name" value="{{ auth()->user()->name }}" placeholder="Customer name" class="rounded border p-2 text-black" required>
            <select name="service" class="rounded border p-2 text-black" required>
                <option>Bath and Brush</option>
                <option>Full Grooming</option>
                <option>Nail Trim</option>
                <option>Ear Cleaning</option>
            </select>
            <input name="schedule" type="datetime-local" class="rounded border p-2 text-black" required>
            <button class="rounded bg-zinc-900 px-4 py-2 text-white">Submit Booking</button>
        </form>
    </div>
</x-layouts.app>
