<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = [
        'kode',
        'nama',
        'sks',
    ];

    public function mahasiswa()
    {
        return $this->belongsToMany(Mahasiswa::class, 'nilai')
                    ->withPivot('nilai', 'semester')
                    ->withTimestamps();
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

}
