<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Produk extends Model
{
    public function Kategori()
    {
        return $this-> belongsTo(Kategori::class);
    }

    public function DetailTransaksi()
    {
        return $this-> belongsTo(DetailTransaksi::class);
    }
}
