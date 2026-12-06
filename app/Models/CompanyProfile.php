<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name', 'tagline', 'about', 'vision', 'mission',
        'address', 'phone', 'email', 'logo',
    ];

    /** Profil perusahaan hanya satu baris data. */
    public static function current(): self
    {
        return static::first() ?? new static([
            'name' => 'Invishield',
            'tagline' => 'Perlindungan tak terlihat untuk jam tangan mewah',
            'about' => 'Invishield menyediakan jasa pemasangan Paint Protection Film (PPF) untuk jam tangan mewah.',
            'address' => 'Isi alamat toko di panel admin',
            'phone' => '08xxxxxxxxxx',
            'email' => 'info@invishield.id',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset($this->logo) : null;
    }
}
