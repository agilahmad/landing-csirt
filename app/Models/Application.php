<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Application extends Model
{
    use HasFactory, HasApiTokens, Auditable;
    protected $guarded = ['id'];

    protected $fillable = [
        'application_name',
        'programmer_id',
    ];

    public function programmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'programmer_id');
    }

    public function pentests(): HasMany
    {
        return $this->hasMany(Pentest::class)
            ->where('type', 'pentest');
    }

    public function vas(): HasMany
    {
        return $this->hasMany(Pentest::class)
            ->where('type', 'vulnerability_assessment');
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
