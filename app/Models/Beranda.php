<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Beranda extends Model
{
    use HasFactory;
    // fungsi model untuk mengambil data yang disimpan dari database yang nantinya akan dipanggil ke dalam view
    protected $table = 'berandas'; // dipanggil nama table sesuai dengan yang ada di migration

    protected $guarded = [];
    // fungsinya untuk mengambil semua nama kolom tanpa harus isi nama kolom nya satu satu
}
