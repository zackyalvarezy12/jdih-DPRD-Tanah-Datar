<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Document;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with('category')
            ->latest();

        // Filter pencarian
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('document_number', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $documents  = $query->paginate(15)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();
        $years      = Document::selectRaw('DISTINCT year')
                        ->whereNotNull('year')
                        ->orderByDesc('year')
                        ->pluck('year');

        return view('admin.documents.index', compact('documents', 'categories', 'years'));
    }

    public function create()
    {
        $categories = Category::active()
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group');

        return view('admin.documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                    => 'required|string|max:255',
            'category_id'              => 'required|exists:categories,id',
            'abstract'                 => 'nullable|string',
            'document_number'          => 'nullable|string|max:100',
            'year'                     => 'nullable|digits:4|integer|min:1945|max:' . (date('Y') + 1),
            'date_issued'              => 'nullable|date',
            'date_effective'           => 'nullable|date',
            'status'                   => 'required|in:aktif,dicabut,diubah',
            'source'                   => 'nullable|string|max:255',
            'place_of_establishment'   => 'required|string|max:255',
            'signing_official'         => 'required|string|max:255',
            'regional_gazette_number'  => 'required|string|max:255',
            'tags'                     => 'nullable|string',
            'is_published'             => 'boolean',
            // PDF wajib saat create
            'pdf_file'                 => 'required|file|mimes:pdf|max:20480', // max 20MB
        ]);

        // ── Upload PDF ──────────────────────────────────────
        $file         = $request->file('pdf_file');
        $originalName = $file->getClientOriginalName();
        $safeName     = time() . '_' . \Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.pdf';
        // Simpan ke storage/app/documents (TIDAK publik)
        $path         = $file->storeAs('documents', $safeName);

        // ── Proses tags ─────────────────────────────────────
        $tags = null;
        if ($request->filled('tags')) {
            $tags = array_map('trim', explode(',', $request->tags));
        }

        $document = Document::create([
            ...$validated,
            'created_by'            => auth()->id(),
            'encrypted_file_path'   => $path,   // akan otomatis dienkripsi
            'file_size'             => $file->getSize(),
            'file_original_name'    => $originalName,
            'tags'                  => $tags,
            'is_published'          => $request->boolean('is_published'),
        ]);

        AdminLog::record('created', 'Document', $document->id,
            "Dokumen baru diunggah: {$document->title}");

        return redirect()->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function show(Document $dokumen)
    {
        $dokumen->load('category', 'author');
        return view('admin.documents.show', compact('dokumen'));
    }

    public function edit(Document $dokumen)
    {
        $categories = Category::active()
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group');

        return view('admin.documents.edit', compact('dokumen', 'categories'));
    }

    public function update(Request $request, Document $dokumen)
    {
        $validated = $request->validate([
            'title'                    => 'required|string|max:255',
            'category_id'              => 'required|exists:categories,id',
            'abstract'                 => 'nullable|string',
            'document_number'          => 'nullable|string|max:100',
            'year'                     => 'nullable|digits:4|integer|min:1945|max:' . (date('Y') + 1),
            'date_issued'              => 'nullable|date',
            'date_effective'           => 'nullable|date',
            'status'                   => 'required|in:aktif,dicabut,diubah',
            'source'                   => 'nullable|string|max:255',
            'place_of_establishment'   => 'required|string|max:255',
            'signing_official'         => 'required|string|max:255',
            'regional_gazette_number'  => 'required|string|max:255',
            'tags'                     => 'nullable|string',
            'is_published'             => 'boolean',
            'pdf_file'                 => 'nullable|file|mimes:pdf|max:20480',
        ]);

        // ── Ganti PDF jika ada upload baru ──────────────────
        if ($request->hasFile('pdf_file')) {
            // Hapus file lama
            if ($dokumen->file_path && Storage::exists($dokumen->file_path)) {
                Storage::delete($dokumen->file_path);
            }

            $file         = $request->file('pdf_file');
            $originalName = $file->getClientOriginalName();
            $safeName     = time() . '_' . \Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.pdf';
            $path         = $file->storeAs('documents', $safeName);

            $validated['encrypted_file_path'] = $path;
            $validated['file_size']            = $file->getSize();
            $validated['file_original_name']   = $originalName;
        }

        // ── Proses tags ─────────────────────────────────────
        if ($request->filled('tags')) {
            $validated['tags'] = array_map('trim', explode(',', $request->tags));
        }

        $validated['is_published'] = $request->boolean('is_published');

        $dokumen->update($validated);

        AdminLog::record('updated', 'Document', $dokumen->id,
            "Dokumen diperbarui: {$dokumen->title}");

        return redirect()->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $dokumen)
    {
        // Hapus file PDF dari storage
        if ($dokumen->file_path && Storage::exists($dokumen->file_path)) {
            Storage::delete($dokumen->file_path);
        }

        AdminLog::record('deleted', 'Document', $dokumen->id,
            "Dokumen dihapus: {$dokumen->title}");

        $dokumen->delete(); // SoftDelete

        return redirect()->route('admin.dokumen.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}