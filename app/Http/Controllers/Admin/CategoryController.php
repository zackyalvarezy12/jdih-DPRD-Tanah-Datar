<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = $this->groupedCategories();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);

        $validated['is_active'] = $request->boolean('is_active', true);

        Category::create($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $kategori)
    {
        return view('admin.categories.edit', compact('kategori'));
    }

    public function update(Request $request, Category $kategori)
    {
        $validated = $this->validatedData($request, $kategori);

        $validated['is_active'] = $request->boolean('is_active');

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $kategori)
    {
        $documentsCount = $kategori->documents()->count();

        if ($documentsCount > 0) {
            $message = "Kategori tidak bisa dihapus karena memiliki {$documentsCount} dokumen.";

            if (request()->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $kategori->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Kategori berhasil dihapus.',
                'html' => view('admin.categories._list', [
                    'categories' => $this->groupedCategories(),
                ])->render(),
            ]);
        }

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function groupedCategories()
    {
        return Category::withCount('documents')
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group');
    }

    private function validatedData(Request $request, ?Category $kategori = null): array
    {
        return $request->validate([
            'name'          => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($kategori?->id),
            ],
            'document_type' => 'required|in:peraturan,monografi,artikel,yurisprudensi,umum',
            'group'         => 'required|in:pusat,provinsi,daerah,dewan,lainnya',
            'color'         => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'description'   => 'nullable|string',
            'sort_order'    => 'nullable|integer|min:0',
            'is_active'     => 'boolean',
        ], [
            'color.regex' => 'Format warna harus berupa kode hex, contoh #1B4F8A.',
        ]);
    }
}
