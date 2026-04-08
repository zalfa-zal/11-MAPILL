<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Room;
use App\Models\EventCategory;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data statistik untuk card dashboard
        $totalApproved  = Event::where('status', 'approved')->count();
        
        // Logika disamakan: Hanya yang benar-benar 'pending' yang dihitung sebagai notifikasi
        $pendingEvents  = Event::where('status', 'pending')->count();
        
        $totalRooms     = Room::where('is_active', true)->count();
        $totalUsers     = User::count();

        // 2. Statistik per kategori bulan ini
        $statsPerCategory = EventCategory::withCount([
            'events as event_count' => function ($q) {
                $q->where('status', 'approved')
                  ->whereMonth('start_datetime', now()->month);
            }
        ])->get();

        // 3. Ambil event terbaru yang butuh persetujuan (status pending)
        // Gunakan relasi 'user' bukan 'requester' jika di model Event kamu pakainya user()
        $recentEvents = Event::with(['user', 'room', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();

        // 4. Pastikan semua variabel ini di-compact ke view
        return view('admin.dashboard', compact(
            'totalApproved',
            'pendingEvents',
            'totalRooms',
            'totalUsers',
            'statsPerCategory',
            'recentEvents'
        ));
    }
}