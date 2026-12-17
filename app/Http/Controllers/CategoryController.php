<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $categories = Category::query()
            ->withCount('documents')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:categories,name'],
            'code' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:categories,code'],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?: '#1e3a8a',
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori arsip berhasil ditambahkan.');
    }

    public function show(Category $category): View
    {
        $documents = $category->documents()
            ->with(['classification', 'uploader'])
            ->latest('document_date')
            ->paginate(10);

        return view('categories.show', compact('category', 'documents'));
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('categories', 'name')->ignore($category->id)],
            'code' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('categories', 'code')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'color' => $validated['color'] ?: '#1e3a8a',
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori arsip berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->documents()->withTrashed()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh dokumen arsip.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori arsip berhasil dihapus.');
    }
}
