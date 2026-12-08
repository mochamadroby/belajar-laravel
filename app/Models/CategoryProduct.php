<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    use HasFactory;

    // 1. Beritahu Laravel nama tabelnya (karena tidak pakai 's')
    protected $table = 'category_product';

    // 2. Beritahu Laravel nama primary key-nya
    protected $primaryKey = 'id_category';

    // 3. Izinkan kolom ini diisi (opsional untuk API GET, tapi penting untuk web)
    protected $fillable = ['category_name', 'description'];
}