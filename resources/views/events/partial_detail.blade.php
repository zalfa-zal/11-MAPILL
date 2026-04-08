<div class="space-y-4">
    <div class="border-b pb-2">
        <h3 class="text-xl font-bold text-gray-800">{{ $event->title }}</h3>
        <p class="text-sm text-blue-600">{{ $event->category->name }} | {{ $event->room->name ?? 'Lokasi Luar' }}</p>
    </div>
    
    <div class="text-sm text-gray-600">
        <p><strong>Waktu:</strong> {{ $event->start_datetime->format('d M Y, H:i') }}</p>
        <p class="mt-2"><strong>Deskripsi:</strong></p>
        <p class="italic">{{ $event->description ?? 'Tidak ada deskripsi.' }}</p>
    </div>

    {{-- Tombol Aksi di dalam Modal --}}
    <div class="flex gap-2 pt-4">
        @if($event->status === 'approved')
             <span class="text-green-600 font-bold">✓ Event Disetujui</span>
        @endif
    </div>
</div>