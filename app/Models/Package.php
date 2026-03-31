<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;
    protected $table = 'packages';
    protected $fillable = [
        'id',
        'name',
        'price',
        'package_type',
        'interval',
        'duration',
        'status',
        'description',
        'created_at',
        'updated_at',
    ];
}
