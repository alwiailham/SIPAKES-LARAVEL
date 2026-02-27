<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rt extends Model
{
    use HasFactory;

    protected $table = 'rt';

    protected $fillable = [
        'rw_id',
        'nomor_rt'
    ];

    public function rw()
    {
        return $this->belongsTo(Rw::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
