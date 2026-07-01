<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $fillable = ['nama', 'nim', 'email', 'kategori', 'isi', 'status', 'balasan'];
}
