<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Infographic;
use App\Models\AdminLog;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InfographicController extends Controller
{
    public function index(Request $request)
    {
        $query = Infographic::latest();
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        $infographics = $query->paginate(15)->withQueryString();
        return view('admin.infographics.index', compact('infographics'));
    }

    public function create()
    {
        return view('admin.infographics.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'image_path'   => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'boolean',
        ]);

        $imagePath = ImageUpload::storeOptimized($request->file('image_path'), 'infographics');

        $infographic = Infographic::create([
            'created_by'   => auth()->id(),
            'title'        => $request->title,
            'description'  => $request->description,
            'image_path'   => $imagePath,
            'is_published' => $request->boolean('is_published'),
        ]);

        AdminLog::record('created', 'Infographic', $infographic->id, "Infografis dibuat: {$infographic->title}");

        return redirect()->route('admin.infografis.index')
            ->with('success', 'Infografis berhasil ditambahkan.');
    }

    public function edit(Infographic $infografi)
    {
        return view('admin.infographics.edit', compact('infografi'));
    }

    public function update(Request $request, Infographic $infografi)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'image_path'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'boolean',
        ]);

        $data = [
            'title'        => $request->title,
            'description'  => $request->description,
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($infografi->image_path);
            $data['image_path'] = ImageUpload::storeOptimized($request->file('image_path'), 'infographics');
        }

        $infografi->update($data);

        AdminLog::record('updated', 'Infographic', $infografi->id, "Infografis diperbarui: {$infografi->title}");

        return redirect()->route('admin.infografis.index')
            ->with('success', 'Infografis berhasil diperbarui.');
    }

    public function destroy(Infographic $infografi)
    {
        Storage::disk('public')->delete($infografi->image_path);
        AdminLog::record('deleted', 'Infographic', $infografi->id, "Infografis dihapus: {$infografi->title}");
        $infografi->delete();

        return redirect()->route('admin.infografis.index')
            ->with('success', 'Infografis berhasil dihapus.');
    }
}
