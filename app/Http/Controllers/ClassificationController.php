<?php

namespace App\Http\Controllers;

use App\Models\Classification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassificationController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $classifications = Classification::query()
            ->withCount('documents')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('classifications.index', compact('classifications', 'search'));
    }

    public function create(): View
    {
        $suggestedCode = $this->generateNextCode();

        return view('classifications.create', compact('suggestedCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30', 'unique:classifications,code'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'retention_years' => ['required', 'integer', 'min:1', 'max:100'],
            'default_access' => ['required', Rule::in(['public', 'confidential'])],
        ]);

        $code = ! empty($validated['code'])
            ? strtoupper(trim($validated['code']))
            : $this->generateNextCode();

        Classification::create([
            'code' => $code,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'retention_years' => (int) $validated['retention_years'],
            'default_access' => $validated['default_access'],
        ]);

        return redirect()->route('classifications.index')
            ->with('success', 'Klasifikasi arsip ('.$code.') berhasil ditambahkan.');
    }

    public function show(Classification $classification): View
    {
        $documents = $classification->documents()
            ->with(['category', 'uploader'])
            ->latest('document_date')
            ->paginate(10);

        return view('classifications.show', compact('classification', 'documents'));
    }

    public function edit(Classification $classification): View
    {
        return view('classifications.edit', compact('classification'));
    }

    public function update(Request $request, Classification $classification): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('classifications', 'code')->ignore($classification->id)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'retention_years' => ['required', 'integer', 'min:1', 'max:100'],
            'default_access' => ['required', Rule::in(['public', 'confidential'])],
        ]);

        $classification->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'retention_years' => (int) $validated['retention_years'],
            'default_access' => $validated['default_access'],
        ]);

        return redirect()->route('classifications.index')
            ->with('success', 'Klasifikasi arsip berhasil diperbarui.');
    }

    public function destroy(Classification $classification): RedirectResponse
    {
        if ($classification->documents()->withTrashed()->exists()) {
            return back()->with('error', 'Klasifikasi tidak dapat dihapus karena masih terhubung dengan dokumen arsip.');
        }

        $classification->delete();

        return redirect()->route('classifications.index')
            ->with('success', 'Klasifikasi arsip berhasil dihapus.');
    }

    private function generateNextCode(): string
    {
        $nextNumber = ((int) Classification::max('id')) + 1;

        return sprintf('KLS-%03d', $nextNumber);
    }
}
