<x-layouts.app>
    <div class="space-y-6">
        <h1 class="text-2xl font-semibold">User Management</h1>
        @include('shared.flash')

        <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-3 rounded-lg border p-4 md:grid-cols-4 dark:border-zinc-700">
            @csrf
            <input name="name" placeholder="Name" class="rounded border p-2 text-black" required>
            <input name="email" type="email" placeholder="Email" class="rounded border p-2 text-black" required>
            <select name="role" class="rounded border p-2 text-black"><option value="admin">Admin</option><option value="staff">Staff</option><option value="customer">Customer</option></select>
            <input name="password" type="password" placeholder="Password" class="rounded border p-2 text-black" required>
            <button class="rounded bg-zinc-900 px-4 py-2 text-white md:col-span-4">Add User</button>
        </form>

        <div class="overflow-x-auto rounded-lg border dark:border-zinc-700">
            <table class="w-full text-sm">
                <thead class="bg-zinc-100 text-left dark:bg-zinc-800"><tr><th class="p-3">Name</th><th>Email</th><th>Role</th><th class="w-40">Action</th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t dark:border-zinc-700">
                            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                                @csrf @method('PATCH')
                                <td class="p-3"><input name="name" value="{{ $user->name }}" class="w-full rounded border p-2 text-black"></td>
                                <td><input name="email" type="email" value="{{ $user->email }}" class="w-full rounded border p-2 text-black"></td>
                                <td><select name="role" class="rounded border p-2 text-black">@foreach(['admin','staff','customer'] as $role)<option @selected($user->role === $role)>{{ $role }}</option>@endforeach</select></td>
                                <td class="space-x-2">
                                    <button class="rounded bg-zinc-800 px-3 py-2 text-white">Save</button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">@csrf @method('DELETE')<button class="rounded bg-red-600 px-3 py-2 text-white">Delete</button></form>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
</x-layouts.app>
