<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    public function index()
    {
        $pages = AboutPage::all()->keyBy('page_key');
        return view('admin.about-pages.index', compact('pages'));
    }

     public function edit(AboutPage $halamanTentang)
    {
        return view('admin.about-pages.edit', compact('halamanTentang'));
    }

    public function update(Request $request, AboutPage $halamanTentang)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $data = [
            'title'   => $request->title,
            'content' => $request->content,
        ];

        if ($request->hasFile('image')) {
            ImageUpload::delete($halamanTentang->image);
            $data['image'] = ImageUpload::storeOptimized($request->file('image'), 'about');
        }

        $halamanTentang->update($data);

        return redirect()->route('admin.halaman-tentang.index')
            ->with('success', 'Halaman berhasil diperbarui.');
    }
}
