<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hasil extends Model
{
    use HasFactory;

    protected $table = 'hasil';   // nama tabel
    protected $primaryKey = 'id_hasil'; 
    public $timestamps = true;    // karena ada created_at

    protected $fillable = [
        'hasil'
    ];

    // Relasi: satu hasil punya banyak variabel
    public function variabels()
    {
        return $this->hasMany(Variabel::class, 'id_hasil', 'id_hasil');
    }
}
