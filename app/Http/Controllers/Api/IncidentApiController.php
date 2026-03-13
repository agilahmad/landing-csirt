<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Enums\IncidentType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IncidentApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $key = $request->header('X-Api-Key');

        if (empty($key) || $key !== config('services.csirt.api_key')) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        try {
            $incidents = Incident::where('type', IncidentType::LaporanMasyarakat->value)
                ->orderBy('created_at', 'desc')
                ->paginate($request->input('per_page', 15))
                ->through(fn($incident) => [
                    'id'                 => $incident->id,
                    'ticket_code'        => $incident->ticket_code,
                    'reporter_name'      => $incident->reporter_name,
                    'application_name'   => $incident->application_name,
                    'vulnerability_name' => $incident->vulnerability_name,
                    'severity'           => $incident->severity instanceof \BackedEnum ? $incident->severity->value : $incident->severity,
                    'repaired_status'    => $incident->repaired_status instanceof \BackedEnum ? $incident->repaired_status->value : $incident->repaired_status,
                    'file_path'          => $incident->file_path ? asset('storage/' . $incident->file_path) : null,
                    'reporting_date'     => $incident->reporting_date?->toDateString(),
                    'created_at'         => $incident->created_at->toISOString(),
                ]);

            return response()->json($incidents);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Server error.', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $key = $request->header('X-Api-Key');

        if (empty($key) || $key !== config('services.csirt.api_key')) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $incident = Incident::where('type', IncidentType::LaporanMasyarakat->value)
            ->findOrFail($id);

        return response()->json([
            'id'                 => $incident->id,
            'ticket_code'        => $incident->ticket_code,
            'reporter_name'      => $incident->reporter_name,
            'application_name'   => $incident->application_name,
            'vulnerability_name' => $incident->vulnerability_name,
            'severity'           => $incident->severity instanceof \BackedEnum ? $incident->severity->value : $incident->severity,
            'repaired_status'    => $incident->repaired_status instanceof \BackedEnum ? $incident->repaired_status->value : $incident->repaired_status,
            'file_path'          => $incident->file_path ? asset('storage/' . $incident->file_path) : null,
            'reporting_date'     => $incident->reporting_date?->toDateString(),
            'created_at'         => $incident->created_at->toISOString(),
        ]);
    }
}
