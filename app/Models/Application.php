<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Application extends Model
{
    use HasFactory, HasApiTokens;
    protected $guarded = ['id'];

    protected $fillable = [
        'application_name',
        'programmer_id',
    ];

    public function programmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'programmer_id');
    }
    
    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
