<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePropertyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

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
        $data = $request->safe()->except('property_image');
        $image = $this->storeImage($request);

        try {
            $request->user()->properties()->create([...$data, 'property_image' => $image]);
        } catch (Throwable $exception) {
            $this->removeImage($image);
            throw $exception;
        }

        return to_route('properties.mine')->with('status', 'Your property was published.');
    }

    public function edit(Property $property): View
    {
        return view('properties.form', compact('property'));
    }

    public function update(SavePropertyRequest $request, Property $property): RedirectResponse
    {
        $data = $request->safe()->except('property_image');
        $image = $request->hasFile('property_image') ? $this->storeImage($request) : null;

        try {
            $previousImage = DB::transaction(function () use ($property, $data, $image) {
                $listing = Property::query()->lockForUpdate()->findOrFail($property->id);
                $previousImage = $listing->property_image;
                $listing->update($image ? [...$data, 'property_image' => $image] : $data);

                return $previousImage;
            });
        } catch (Throwable $exception) {
            if ($image) {
                $this->removeImage($image);
            }
            throw $exception;
        }

        if ($image) {
            $this->removeImage($previousImage);
        }

        return to_route('properties.mine')->with('status', 'Your property was updated.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $image = DB::transaction(function () use ($property) {
            $listing = Property::query()->lockForUpdate()->findOrFail($property->id);
            $listing->delete();

            return $listing->property_image;
        });

        $this->removeImage($image);

        return to_route('properties.mine')->with('status', 'Your property was deleted.');
    }

    public function image(Property $property): StreamedResponse
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($property->property_image), 404);

        return $disk->response($property->property_image, null, [
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function storeImage(SavePropertyRequest $request): string
    {
        $path = $request->file('property_image')->store('properties', 'local');

        if ($path === false) {
            throw ValidationException::withMessages(['property_image' => 'The image could not be saved. Please try again.']);
        }

        return $path;
    }

    private function removeImage(string $path): void
    {
        try {
            if (! Storage::disk('local')->delete($path)) {
                report('Could not remove a property image from local storage.');
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
