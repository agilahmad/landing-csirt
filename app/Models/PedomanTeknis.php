<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedomanTeknis extends Model
{
    protected $table = 'pedoman_teknis';

    protected $fillable = [
        'category',
        'platform',
        'icon',
        'title',
        'file_path',
    ];
}