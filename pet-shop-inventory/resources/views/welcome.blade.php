<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>@include('partials.head')</head>
    <body class="min-h-screen bg-slate-50 text-slate-950">
        <main class="mx-auto flex min-h-screen max-w-5xl flex-col justify-center gap-8 px-6">
            <div class="space-y-3">
                <h1 class="text-4xl font-semibold">Pet Shop Inventory System</h1>
                <p class="max-w-2xl text-slate-700">Role-based POS and inventory management with users, products, pets, suppliers, sales, receipts, stock alerts, reports, shop browsing, and grooming bookings.</p>
            </div>
            <div class="flex gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded bg-zinc-900 px-5 py-3 text-white">Open Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded bg-zinc-900 px-5 py-3 text-white">Log In</a>
                    <a href="{{ route('register') }}" class="rounded border px-5 py-3">Register</a>
                @endauth
            </div>
        </main>
    </body>
</html>
