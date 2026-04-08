<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // 1. Tentukan nama tabel (opsional, jika nama tabelmu 'categories')
    protected $table = 'categories';

    // 2. Tentukan kolom mana saja yang boleh diisi (Mass Assignment)
    // Sesuaikan dengan kolom yang ada di database-mu (misal: name, slug)
    protected $fillable = [
        'name',
        'slug',
    ];

    // 3. Jika kamu ingin menghubungkan ke model Event (Relasi)
    // Satu kategori bisa punya banyak event
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}