<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Startup;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StartupController extends Controller
{
    public function __construct(private readonly MediaStorageService $mediaStorage)
    {
    }

    public function index(): View
    {
        return view('admin.startups.index', [
            'startups' => Startup::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.startups.form', [
            'startup' => new Startup(),
            'stages' => Startup::STAGES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStartup($request);

        $imagePath = $request->hasFile('image')
            ? $this->mediaStorage->upload($request->file('image'), 'startups')
            : null;

        Startup::create([
            ...$validated,
            'slug' => Startup::generateUniqueSlug($validated['name']),
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.startups.index')->with('status', 'Startup inkubator berhasil ditambahkan.');
    }

    public function edit(Startup $startup): View
    {
        return view('admin.startups.form', [
            'startup' => $startup,
            'stages' => Startup::STAGES,
        ]);
    }

    public function update(Request $request, Startup $startup): RedirectResponse
    {
        $validated = $this->validateStartup($request);

        $imagePath = $startup->image_path;
        if ($request->hasFile('image')) {
            $this->mediaStorage->delete($startup->image_path);
            $imagePath = $this->mediaStorage->upload($request->file('image'), 'startups');
        }

        $startup->update([
            ...$validated,
            'slug' => Startup::generateUniqueSlug($validated['name'], $startup->id),
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.startups.index')->with('status', 'Startup inkubator berhasil diperbarui.');
    }

    public function destroy(Startup $startup): RedirectResponse
    {
        $this->mediaStorage->delete($startup->image_path);
        $startup->delete();

        return redirect()->route('admin.startups.index')->with('status', 'Startup inkubator berhasil dihapus.');
    }

    /**
     * Validate startup payload consistently across store and update.
     *
     * @return array<string, mixed>
     */
    private function validateStartup(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'product_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'stage' => ['required', Rule::in(array_keys(Startup::STAGES))],
            'founder_names' => ['required', 'string', 'max:255'],
            'cohort_year' => ['required', 'string', 'max:10'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);
    }
}
