<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\IndonesianValidation;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use IndonesianValidation;

    private function rules(bool $imageRequired): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, $this->rules(true), ['description' => 'Keterangan']);
        $data['image'] = ImageUpload::store($request->file('image'), 'galleries');

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request, $this->rules(false), ['description' => 'Keterangan']);

        if ($request->hasFile('image')) {
            ImageUpload::delete($gallery->image);
            $data['image'] = ImageUpload::store($request->file('image'), 'galleries');
        } else {
            unset($data['image']);
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        ImageUpload::delete($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
