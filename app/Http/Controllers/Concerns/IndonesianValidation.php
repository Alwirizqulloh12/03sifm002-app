<?php

namespace App\Http\Controllers\Concerns;

trait IndonesianValidation
{
    protected function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute melebihi batas maksimal (:max).',
            'min' => ':attribute minimal :min karakter/nilai.',
            'numeric' => ':attribute harus berupa angka.',
            'email' => 'Format :attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat :values.',
            'unique' => ':attribute sudah digunakan.',
        ];
    }

    protected function attributeNames(): array
    {
        return [
            'title' => 'Judul',
            'category' => 'Kategori',
            'suitable_for' => 'Cocok untuk',
            'price' => 'Harga',
            'image' => 'Gambar',
            'content' => 'Isi artikel',
            'description' => 'Keterangan',
            'name' => 'Nama perusahaan',
            'tagline' => 'Tagline',
            'about' => 'Tentang perusahaan',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'address' => 'Alamat',
            'phone' => 'Telepon',
            'email' => 'Email',
            'logo' => 'Logo',
            'password' => 'Password',
        ];
    }

    /** Validasi request dengan pesan & nama atribut berbahasa Indonesia. */
    protected function validated($request, array $rules, array $attributes = []): array
    {
        return $request->validate($rules, $this->messages(), array_merge($this->attributeNames(), $attributes));
    }
}
