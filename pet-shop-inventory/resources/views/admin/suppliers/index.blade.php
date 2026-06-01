<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Supplier Management</h1>
        @include('shared.flash')

        <form method="POST" action="{{ route('admin.suppliers.store') }}" class="grid gap-3 rounded-lg border p-4 md:grid-cols-3 dark:border-zinc-700">
            @csrf
            <input name="name" placeholder="Supplier name" class="rounded border p-2 text-black" required>
            <input name="contact" placeholder="Contact details" class="rounded border p-2 text-black" required>
            <button class="rounded bg-zinc-900 px-4 py-2 text-white">Add Supplier</button>
        </form>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach($suppliers as $supplier)
                <article class="rounded-lg border p-4 dark:border-zinc-700">
                    <form method="POST" action="{{ route('admin.suppliers.update', $supplier) }}" class="grid gap-2">
                        @csrf @method('PATCH')
                        <input name="name" value="{{ $supplier->name }}" class="rounded border p-2 text-black">
                        <input name="contact" value="{{ $supplier->contact }}" class="rounded border p-2 text-black">
                        <p class="text-sm text-zinc-500">{{ $supplier->products_count }} linked product(s)</p>
                        <button class="rounded bg-zinc-800 px-3 py-2 text-white">Save Supplier</button>
                    </form>
                    <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" class="mt-2">@csrf @method('DELETE')<button class="w-full rounded bg-red-600 px-3 py-2 text-white">Delete</button></form>
                </article>
            @endforeach
        </div>
        {{ $suppliers->links() }}
    </div>
</x-layouts.app>
