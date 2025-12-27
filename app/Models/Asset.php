<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = ['nama_asset', 'kategori', 'jumlah', 'status'];

}
