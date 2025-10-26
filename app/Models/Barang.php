<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama',
        'stok',
        'status',
        'gambar'
    ];

    public function forms()
    {
        return $this->hasMany(Form::class, 'barang_id');
    }
}
