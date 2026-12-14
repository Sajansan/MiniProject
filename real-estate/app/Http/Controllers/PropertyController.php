<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePropertyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        return view('properties.index', [
            'properties' => Property::with('user:id,name')->latest()->orderByDesc('id')->paginate(9),
            'mine' => false,
        ]);
    }

    public function mine(Request $request): View
    {
        return view('properties.index', [
            'properties' => $request->user()->properties()->with('user:id,name')->latest()->orderByDesc('id')->paginate(9),
            'mine' => true,
        ]);
    }

    public function create(): View
    {
        return view('properties.form', ['property' => new Property]);
    }

    public function store(SavePropertyRequest $request): RedirectResponse
    {
        $request->user()->properties()->create($request->validated());

        return to_route('properties.mine')->with('status', 'Your property was published.');
    }

    public function edit(Property $property): View
    {
        return view('properties.form', compact('property'));
    }

    public function update(SavePropertyRequest $request, Property $property): RedirectResponse
    {
        $property->update($request->validated());

        return to_route('properties.mine')->with('status', 'Your property was updated.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $property->delete();

        return to_route('properties.mine')->with('status', 'Your property was deleted.');
    }
}
