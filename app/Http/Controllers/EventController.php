<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Room;
use App\Models\EventCategory;
use App\Models\EventAttachment;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
{
    // Mengambil semua event untuk tabel admin
    $events = Event::with(['room', 'category', 'user'])->latest()->paginate(10);
    
    // Menghitung jumlah event yang statusnya masih 'pending' untuk notifikasi di sidebar
    $pendingEvents = Event::where('status', 'pending')->count();

    return view('admin.events.index', compact('events', 'pendingEvents'));
}

    public function riwayat()
    {
        $events = Event::where('user_id', auth()->id())
            ->with(['category', 'room'])
            ->latest()
            ->get();
        return view('events.riwayat', compact('events'));
    }

    public function create()
    {
        $categories = EventCategory::all();
        $rooms = Room::all();
        return view('events.create', compact('categories', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'category_id'      => 'required|exists:event_categories,id',
            'room_id'          => 'nullable|exists:rooms,id',
            'start_datetime'   => 'required|date',
            'end_datetime'     => 'required|date|after:start_datetime',
            'description'      => 'nullable|string',
            'target_audience'  => 'nullable|string|max:255',
            'attachments.*'    => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        if ($request->room_id) {
            $conflict = $this->checkRoomConflict($request->room_id, $request->start_datetime, $request->end_datetime);
            if ($conflict) {
                return back()->withErrors(['room_id' => 'Ruangan sudah digunakan pada waktu tersebut.'])->withInput();
            }
        }

        $status = ($request->status === 'draft') ? 'draft' : (auth()->user()->isAdmin() ? 'approved' : 'pending');

        $event = Event::create(array_merge($validated, [
            'user_id'      => auth()->id(), 
            'requested_by' => auth()->id(),
            'status'       => $status,
        ]));

        

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('event-attachments', 'public');
                EventAttachment::create([
                    'event_id'    => $event->id,
                    'file_name'   => $file->getClientOriginalName(),
                    'file_path'   => $path,
                    'file_type'   => 'proposal',
                    'file_size'   => $file->getSize(),
                    'uploaded_by' => auth()->id(),
                ]);
            }
        }

        return redirect()->route('events.riwayat')->with('success', 'Pengajuan berhasil terkirim!');
    }

    public function show(Event $event)
{
    // 1. Load semua relasi yang dibutuhkan
    $event->load(['user', 'room', 'category', 'attachments']);

    // 2. Inisialisasi variabel agar tidak error di Blade
    $isSubscribed = false;
    $userRsvp = null;

    // 3. Ambil data jika user sudah login
    if (auth()->check()) {
        $userId = auth()->id();
        
        // Ambil status subscribe
        $isSubscribed = $event->isSubscribedBy($userId);
        
        // Ambil data RSVP (sudah ada fungsinya di Model Event)
        $userRsvp = $event->userRsvp($userId);
    }

    // 4. Kirim ke view (Pastikan userRsvp masuk ke dalam compact)
    return view('events.show', compact('event', 'isSubscribed', 'userRsvp'));
}

    // --- TAMBAHKAN FUNGSI APPROVE DAN REJECT DI BAWAH INI ---

    /**
     * Menyetujui pengajuan event oleh Admin.
     */
    public function approve(Event $event)
    {
        $event->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pengajuan event berhasil disetujui.');
    }

    /**
     * Menolak pengajuan event oleh Admin.
     */
    public function reject(Request $request, Event $event)
    {
        $event->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason, // Opsional jika kamu punya kolom alasan
            'rejected_by' => auth()->id(),
        ]);

        return back()->with('info', 'Pengajuan event telah ditolak.');
    }

    private function checkRoomConflict($roomId, $start, $end)
    {
        return Event::where('room_id', $roomId)
            ->whereIn('status', ['pending', 'approved', 'approved_guru'])
            ->where(function ($q) use ($start, $end) {
                $q->where('start_datetime', '<', $end)
                    ->where('end_datetime', '>', $start);
            })->exists();
    }
}