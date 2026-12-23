<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __construct(private readonly MediaStorageService $mediaStorage)
    {
    }

    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $this->mediaStorage->upload($request->file('image'), 'facilities')
            : null;

        Facility::create([
            'name' => $validated['name'],
            'slug' => Facility::generateUniqueSlug($validated['name']),
            'category' => $validated['category'],
            'capacity' => $validated['capacity'] ?? null,
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $facility->image_path;
        if ($request->hasFile('image')) {
            $this->mediaStorage->delete($facility->image_path);
            $imagePath = $this->mediaStorage->upload($request->file('image'), 'facilities');
        }

        $facility->update([
            'name' => $validated['name'],
            'slug' => Facility::generateUniqueSlug($validated['name'], $facility->id),
            'category' => $validated['category'],
            'capacity' => $validated['capacity'] ?? null,
            'description' => $validated['description'],
            'image_path' => $imagePath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->mediaStorage->delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
