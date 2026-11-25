<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'biodata_peserta';

    protected $fillable = [
        'nama',
        'ttl',
        'asal',
        'nomor',
        'email',
        'gender',
    ];

    public $timestamps = false;
}
