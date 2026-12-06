<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\IndonesianValidation;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use IndonesianValidation;

    private array $labels = [
        'title' => 'Nama layanan',
        'description' => 'Deskripsi',
    ];

    private function rules(bool $imageRequired): array
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'suitable_for' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->q, fn ($q, $s) => $q->where(function ($w) use ($s) {
                $w->where('title', 'like', "%{$s}%")
                    ->orWhere('category', 'like', "%{$s}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, $this->rules(true), $this->labels);
        $data['image'] = ImageUpload::store($request->file('image'), 'services');

        Service::create($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, $this->rules(false), $this->labels);

        if ($request->hasFile('image')) {
            ImageUpload::delete($service->image);
            $data['image'] = ImageUpload::store($request->file('image'), 'services');
        } else {
            unset($data['image']);
        }

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        ImageUpload::delete($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
