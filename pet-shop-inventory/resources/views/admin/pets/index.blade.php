<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">Pet Management</h1>
        @include('shared.flash')

        <form method="POST" action="{{ route('admin.pets.store') }}" enctype="multipart/form-data" class="grid gap-3 rounded-lg border p-4 md:grid-cols-3 dark:border-zinc-700">
            @csrf
            <input name="name" placeholder="Pet name" class="rounded border p-2 text-black" required>
            <input name="breed" placeholder="Breed" class="rounded border p-2 text-black" required>
            <input name="price" type="number" step="0.01" min="0" placeholder="Price" class="rounded border p-2 text-black" required>
            <input name="quantity" type="number" min="0" placeholder="Quantity" class="rounded border p-2 text-black" required>
            <input name="image" type="file" accept="image/*" class="rounded border p-2">
            <button class="rounded bg-zinc-900 px-4 py-2 text-white">Add Pet</button>
        </form>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($pets as $pet)
                <article class="rounded-lg border p-4 dark:border-zinc-700">
                    <div class="flex gap-3">
                        <div class="h-20 w-20 rounded bg-zinc-100 dark:bg-zinc-800">@if($pet->image)<img src="{{ asset('storage/'.$pet->image) }}" class="h-full w-full rounded object-cover" alt="{{ $pet->name }}">@endif</div>
                        <div><h2 class="font-semibold">{{ $pet->name }}</h2><p class="text-sm text-zinc-500">{{ $pet->breed }}</p><p class="text-sm">P{{ number_format($pet->price, 2) }} - {{ $pet->quantity }} available</p></div>
                    </div>
                    <form method="POST" action="{{ route('admin.pets.update', $pet) }}" enctype="multipart/form-data" class="mt-4 grid gap-2">
                        @csrf @method('PATCH')
                        <input name="name" value="{{ $pet->name }}" class="rounded border p-2 text-black">
                        <input name="breed" value="{{ $pet->breed }}" class="rounded border p-2 text-black">
                        <div class="grid grid-cols-2 gap-2"><input name="price" type="number" step="0.01" min="0" value="{{ $pet->price }}" class="rounded border p-2 text-black"><input name="quantity" type="number" min="0" value="{{ $pet->quantity }}" class="rounded border p-2 text-black"></div>
                        <input name="image" type="file" accept="image/*" class="rounded border p-2">
                        <button class="rounded bg-zinc-800 px-3 py-2 text-white">Save Pet</button>
                    </form>
                    <form method="POST" action="{{ route('admin.pets.destroy', $pet) }}" class="mt-2">@csrf @method('DELETE')<button class="w-full rounded bg-red-600 px-3 py-2 text-white">Delete</button></form>
                </article>
            @endforeach
        </div>
        {{ $pets->links() }}
    </div>
</x-layouts.app>
