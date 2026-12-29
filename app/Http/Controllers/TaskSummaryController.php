<?php

namespace App\Http\Controllers;

use App\Services\BookingChecks;
use Illuminate\Http\JsonResponse;

class TaskSummaryController extends Controller
{
    /**
     * Anzahl offener Aufgaben des Dashboards für die Ulanzi-Uhr (AWTRIX), ohne Namen oder andere Personendaten.
     *
     * text und color sind direkt als Custom App von AWTRIX verwendbar: rot bei dringenden Aufgaben,
     * orange bei offenen, grün wenn alles erledigt ist.
     */
    public function __invoke(BookingChecks $checks): JsonResponse
    {
        $tasks = $checks->dashboardTasks();
        $total = $tasks->count();
        $urgent = $tasks->where('urgent', true)->count();

        return response()->json([
            'text' => (string) $total,
            'color' => match (true) {
                $urgent > 0 => '#FF0000',
                $total > 0 => '#FFA500',
                default => '#00FF00',
            },
            'total' => $total,
            'urgent' => $urgent,
        ]);
    }
}
