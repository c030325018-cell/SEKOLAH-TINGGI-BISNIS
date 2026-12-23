<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.study-programs.index', [
            'programs' => StudyProgram::orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => new StudyProgram()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
        ]);

        StudyProgram::create([
            ...$validated,
            'slug' => StudyProgram::generateUniqueSlug($validated['name']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:20'],
            'accreditation' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
        ]);

        $studyProgram->update([
            ...$validated,
            'slug' => StudyProgram::generateUniqueSlug($validated['name'], $studyProgram->id),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
