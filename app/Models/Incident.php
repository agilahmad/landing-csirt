<?php

namespace App\Models;

use App\Enums\IncidentType;
use App\Enums\RepairedStat;
use App\Enums\Severity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Incident extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_code',
        'type',
        'file_path',
        'application_name',
        'reporter_name',
        'reporter_email',
        'reporting_date',
        'vulnerability_name',
        'severity',
        'repaired_status',
        'created_by',
    ];

    protected static function booted() {
        static::creating(function (Incident $incident) {
            if(empty($incident->ticket_code)){
                $incident->ticket_code = 'TIK-' . strtoupper(substr(str_replace('-', '', Str::uuid()->toString()), 0, 12));
            }
            if(empty($incident->created_by)){
                $incident->created_by = Auth::id();
            }
         
            if (empty($incident->repaired_status)) {
                $incident->repaired_status = RepairedStat::Belum->value;
            }
        });
    }

    public function casts(): array {
        return [
            'type' => IncidentType::class,
            'severity' => Severity::class,
            'repaired_status' => RepairedStat::class,
            'reporting_date' => 'date',
        ];
    }
    public function reporter() {
        return $this->belongsTo(User::class, 'reporter_id');
    }

   
}
