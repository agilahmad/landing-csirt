<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'incident_id',
        'is_read',
        'evidence_id',
        'pentest_id'
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
    public function pentest()
    {
        return $this->belongsTo(Pentest::class);
    }

    public function evidence()
    {
        return $this->belongsTo(Evidence::class);
    }
}
