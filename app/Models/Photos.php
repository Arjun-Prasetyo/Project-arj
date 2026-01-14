<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photos extends Model
{
    protected $primaryKey = 'id_photo';
    use HasFactory;
    protected $fillable = [
        'id_photo',
        'PhotosName',
        'id_product',
        'isMain',
    ];
}
