<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Kategori extends Model
{
    public function Produk()
    {
        return $this-> hasMany(Produk::class);
    }
}
