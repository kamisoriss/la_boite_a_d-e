<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Tables;
use Illuminate\Http\Request;

class ReservationApiController extends Controller
{
    public function availability(Request $request)
    {
        $request->validate(['date' => ['required', 'date']]);

        $tables = Tables::where('is_active', true)
            ->orderBy('id_tables')
            ->get();

        $reservations = Reservation::where('reservation_date', $request->date)
            ->whereIn('status', ['PENDING', 'CONFIRMED'])
            ->get();

        return response()->json([
            'tables'       => $tables,
            'reservations' => $reservations,
        ]);
    }

    public function tables()
    {
        return response()->json(
            Tables::where('is_active', true)->orderBy('id_tables')->get()
        );
    }

    // POST /api/reservations : Enregistre une nouvelle réservation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_date'   => ['required', 'date', 'after_or_equal:today'],
            'time_slot_start_at' => ['required', 'date_format:H:i'],
            'time_slot_end_at'   => ['required', 'date_format:H:i', 'after:time_slot_start_at'],
            'participants'       => ['required', 'integer', 'min:1'],
            'id_tables'          => ['required', 'integer', 'exists:pgsql.tables,id_tables'],
        ]);

        // 1. Vérifier que la table est active et peut accueillir ce nombre de participants
        $table = Tables::where('id_tables', $validated['id_tables'])
            ->where('is_active', true)
            ->firstOrFail();

        if ($validated['participants'] > $table->capacity) {
            return response()->json([
                'message' => "Cette table accepte au maximum {$table->capacity} participants.",
            ], 422);
        }

        // 2. Vérifier qu'aucune réservation active ne chevauche déjà ce créneau sur cette table
        $conflict = Reservation::where('id_tables', $validated['id_tables'])
            ->where('reservation_date', $validated['reservation_date'])
            ->whereIn('status', ['PENDING', 'CONFIRMED'])
            ->where('time_slot_start_at', '<', $validated['time_slot_end_at'])
            ->where('time_slot_end_at', '>', $validated['time_slot_start_at'])
            ->exists();

        if ($conflict) {
            return response()->json([
                'message' => 'Ce créneau vient déjà d’être réservé sur cette table.',
            ], 422);
        }

        // 3. Créer la réservation pour l'utilisateur connecté
        $reservation = Reservation::create([
            'reservation_date'   => $validated['reservation_date'],
            'time_slot_start_at' => $validated['time_slot_start_at'],
            'time_slot_end_at'   => $validated['time_slot_end_at'],
            'participants'       => $validated['participants'],
            'status'             => 'PENDING',
            'id_tables'          => $validated['id_tables'],
            'id_users'           => $request->user()->id_users,
        ]);

        return response()->json($reservation, 201);
    }

    // GET /api/mes-reservations : Récupère les réservations du client connecté
    public function mesreservations(Request $request)
    {
        $reservations = Reservation::with('table')
            ->where('id_users', $request->user()->id_users)
            ->orderByDesc('reservation_date')
            ->orderBy('time_slot_start_at', 'asc')
            ->get();

        return response()->json($reservations);
    }
}
