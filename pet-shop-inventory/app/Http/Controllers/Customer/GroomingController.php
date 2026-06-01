<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use Illuminate\Http\Request;

class GroomingController extends Controller
{
    public function create()
    {
        return view('customer.groomings.create');
    }

    public function store(Request $request)
    {
        Grooming::create($request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'service' => ['required', 'string', 'max:255'],
            'schedule' => ['required', 'date', 'after:now'],
        ]));

        return redirect()->route('customer.shop')->with('status', 'Grooming appointment booked.');
    }
}
