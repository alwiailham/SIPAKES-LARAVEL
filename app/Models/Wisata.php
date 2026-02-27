<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $table = 'wisata';

    protected $fillable = [
        'user_id',
        'nama_wisata',
        'lokasi',
        'deskripsi',
        'foto'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
