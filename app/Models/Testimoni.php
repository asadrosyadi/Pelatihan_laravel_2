<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use HasFactory;
    protected $table = 'tabel_testimoni';
    protected $fillable = [
        'nama_pemberi_testimoni',
        'isi_testimoni',
    ];
}
