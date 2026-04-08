<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes - Student Hub SMKN 1 Purwokerto
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('calendar.index');
});

// 2. RUTE UNTUK SEMUA USER LOGIN
Route::middleware('auth')->group(function () {
    
    // Kalender
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
    
    // --- FITUR PRESENSI ---
    Route::get('/presensi', function() {
        return view('presensi.index'); 
    })->name('presensi.index');

    // --- RIWAYAT PENGAJUAN (KHUSUS SISWA) ---
    Route::get('/riwayat-pengajuan', function() {
        $events = \App\Models\Event::where('user_id', auth()->id())
            ->with(['category', 'room'])
            ->latest()
            ->get();
        return view('events.riwayat', compact('events'));
    })->name('events.riwayat');

    // --- STORE EVENT ---
    Route::post('/events/submit', function(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:event_categories,id',
            'start_datetime' => 'required',
            'end_datetime' => 'required',
        ]);

        \App\Models\Event::create([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'room_id' => $request->room_id,
            'start_datetime' => $request->start_datetime,
            'end_datetime' => $request->end_datetime,
            'description' => $request->description,
            'user_id' => auth()->id(),
            'requested_by' => auth()->id(),
            'status' => auth()->user()->isAdmin() ? 'approved' : 'pending',
        ]);

        return redirect()->route('events.riwayat')->with('success', 'Pengajuan berhasil terkirim!');
    })->name('events.store'); 

    // Resource Event (Default)
    Route::resource('events', EventController::class)->except(['store']);

    // RSVP & Subscribe
    Route::post('events/{event}/rsvp', [RsvpController::class, 'store'])->name('rsvp.store');
    Route::delete('events/{event}/rsvp', [RsvpController::class, 'destroy'])->name('rsvp.destroy');
    Route::post('events/{event}/subscribe', [SubscriptionController::class, 'toggle'])->name('events.subscribe');

    // Notifikasi & Laporan
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('report.index');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// 3. RUTE KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // --- PERBAIKAN: Menambahkan rute admin.events.index ---
    Route::get('/events/manage', [EventController::class, 'index'])->name('events.index');
    
    Route::resource('users', UserController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('categories', CategoryController::class);
    Route::post('/events/{event}/approve', [EventController::class, 'approve'])->name('events.approve');
    Route::post('/events/{event}/reject', [EventController::class, 'reject'])->name('events.reject');
});

// 4. RUTE KHUSUS SISWA
Route::middleware(['auth', 'siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', function () {
        return view('siswa.dashboard'); 
    })->name('dashboard');
});

// 5. LOGOUT
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';