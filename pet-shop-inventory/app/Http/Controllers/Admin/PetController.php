<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        return view('admin.pets.index', ['pets' => Pet::latest()->paginate(10)]);
    }

    public function store(Request $request)
    {
        Pet::create($this->validatedData($request));

        return back()->with('status', 'Pet added.');
    }

    public function update(Request $request, Pet $pet)
    {
        $pet->update($this->validatedData($request, $pet));

        return back()->with('status', 'Pet updated.');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return back()->with('status', 'Pet deleted.');
    }

    private function validatedData(Request $request, ?Pet $pet = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'breed' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pets', 'public');
        } elseif ($pet) {
            unset($data['image']);
        }

        return $data;
    }
}
