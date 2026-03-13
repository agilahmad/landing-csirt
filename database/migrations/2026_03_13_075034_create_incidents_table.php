<?php

use App\Enums\IncidentType;
use App\Enums\RepairedStat;
use App\Enums\Severity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code');
            $table->string('application_name')->nullable();
            $table->enum('type', array_column(IncidentType::cases(), 'value'));
            $table->string('reporter_name')->nullable();
            $table->date('reporting_date');
            $table->string('file_path')->nullable();
            $table->string('vulnerability_name');
            $table->enum('severity', array_column(Severity::cases(), 'value'));
            $table->enum('repaired_status', array_column(RepairedStat::cases(), 'value'))->default(RepairedStat::Belum->value);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
