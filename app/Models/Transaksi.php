<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Transaksi extends Model
{
    public function DetailTransaksi()
    {
        return $this-> hasMany(DetailTransaksi::class);
    }

    public function User()
    {
        return $this-> belongsTo(User::class);
    }
}
