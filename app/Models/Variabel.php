<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Variabel extends Model
{
    use HasFactory;

    protected $table = 'variabel';
    protected $primaryKey = 'id_variabel';
    public $timestamps = false; // tabel variabel tidak pakai created_at/updated_at

    protected $fillable = [
        'id_hasil',
        'nama_variabel',
        'nilai'
    ];

    // Relasi: variabel milik satu hasil
    public function hasil()
    {
        return $this->belongsTo(Hasil::class, 'id_hasil', 'id_hasil');
    }
}
