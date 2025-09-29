<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'prodi',
        'angkatan',
    ];

    public function mataKuliah()
    {
        return $this->belongsToMany(MataKuliah::class, 'nilai')
                    ->withPivot('nilai', 'semester')
                    ->withTimestamps();
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
    protected static function boot()
{
    parent::boot();

    static::deleting(function($mahasiswa) {
        $mahasiswa->nilai()->delete();
    });
}
    public function user()
{
    return $this->hasOne(User::class, 'nim', 'nim');
}


}
