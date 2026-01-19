<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';
    
    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi'
    ];

    // Relasi dengan Berita
    public function berita()
    {
        return $this->hasMany(Berita::class, 'kategori_id');
    }

    public function galeris()
{
    return $this->hasMany(Galeri::class, 'kategori_id');
}

}