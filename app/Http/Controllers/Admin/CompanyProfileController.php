<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\IndonesianValidation;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    use IndonesianValidation;

    public function edit()
    {
        $profile = CompanyProfile::current();

        return view('admin.company.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $this->validated($request, [
            'name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'about' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profile = CompanyProfile::first() ?? new CompanyProfile();

        if ($request->hasFile('logo')) {
            ImageUpload::delete($profile->logo);
            $data['logo'] = ImageUpload::store($request->file('logo'), 'company');
        } else {
            unset($data['logo']);
        }

        $profile->fill($data)->save();

        return redirect()->route('admin.company.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
