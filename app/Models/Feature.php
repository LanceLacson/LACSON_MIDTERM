<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feature extends Model
{
    use HasFactory;

    protected $table = 'features';
    
    protected $primarykey = 'id';

    protected $fillable = [
        'feature_name',
        'description',
    ];
}
