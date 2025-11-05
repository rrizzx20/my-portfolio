<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // Nama tabel di database (sesuai migration kamu)
    protected $table = 'contact';

    // Kolom yang boleh diisi lewat create()
    protected $fillable = [
        'Nama',
        'email',
        'message',
    ];
}
