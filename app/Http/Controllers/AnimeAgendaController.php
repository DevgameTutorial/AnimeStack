<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnimeSchedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AnimeAgendaController extends Controller
{
    public function index()
    {
        // Dapatkan jadwal anime berdasarkan hari dengan informasi tambahan
        $scheduleData = DB::table('anime_schedule')
            ->join('anime_management', 'anime_schedule.anime_id', '=', 'anime_management.id')
            ->select(
                'anime_schedule.*',
                'anime_management.id as anime_id',
                'anime_management.title',
                'anime_management.thumbnail',
                'anime_management.synopsis',
                'anime_management.total_episodes',
                'anime_management.status_ongoing'
            )
            ->orderBy('anime_schedule.day')
            ->orderBy('anime_schedule.position')
            ->get();

        // Konversi day menjadi lowercase dan kelompokkan
        $schedule = collect();
        foreach ($scheduleData as $item) {
            $day = Str::lower($item->day);
            if (!$schedule->has($day)) {
                $schedule[$day] = collect();
            }
            $schedule[$day]->push($item);
        }

        // Nama hari dalam bahasa Indonesia
        $days = [
            'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'
        ];

        return view('guest-layouts.anime-agenda', compact('schedule', 'days'));
    }
}
