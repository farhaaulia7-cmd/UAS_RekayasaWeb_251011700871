<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'gambar',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];

    public function getKodeBukuAttribute(): string
    {
        return 'BK-' . str_pad((string) $this->id_buku, 4, '0', STR_PAD_LEFT);
    }

    public function getGambarUrlAttribute(): string
    {
        if (!$this->gambar) {
            return asset('images/default-cover.svg');
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        return asset('storage/' . $this->gambar);
    }
}
