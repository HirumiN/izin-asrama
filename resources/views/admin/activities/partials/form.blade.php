@php
    $dateValue = old('date', $activity?->date?->format('Y-m-d') ?? today()->format('Y-m-d'));
    $startValue = old('start_time', $activity?->start_time ? substr($activity->start_time, 0, 5) : '19:00');
    $endValue = old('end_time', $activity?->end_time ? substr($activity->end_time, 0, 5) : '20:00');
    $defaultOpen = $activity?->open_at?->format('Y-m-d\TH:i') ?? $dateValue.'T'.$startValue;
    $defaultClose = $activity?->close_at?->format('Y-m-d\TH:i') ?? $dateValue.'T'.$endValue;
    $openValue = old('open_at', $defaultOpen);
    $closeValue = old('close_at', $defaultClose);
    $autoCloseValue = old('auto_close', $activity?->auto_close ?? true);
@endphp

<div class="max-w-2xl mx-auto space-y-6">
    <!-- Back button -->
    <a href="{{ route('admin.activities.index') }}"
        class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        Kembali ke Daftar Kegiatan
    </a>

    <!-- Form Card -->
    <div class="glass-card p-6 border-slate-200/80 shadow-md">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
            <div class="p-2 bg-blue-50 border border-blue-100 text-blue-600 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">{{ $activity ? 'Edit Kegiatan' : 'Form Kegiatan Baru' }}</h3>
                <p class="text-xs text-slate-500 font-medium">Atur jadwal kegiatan sekaligus kapan absensi dibuka dan ditutup.</p>
            </div>
        </div>

        <form action="{{ $action }}" method="POST" class="space-y-5">
            @csrf
            @if($method !== 'POST')
                @method($method)
            @endif

            <!-- Nama Kegiatan -->
            <div class="space-y-2">
                <label for="name" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Nama Kegiatan</label>
                <input type="text" name="name" id="name" value="{{ old('name', $activity?->name) }}" required
                    placeholder="Contoh: Apel Malam Minggu, Gotong Royong Asrama..."
                    class="w-full px-4 py-2.5 bg-white border @error('name') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">
                @error('name')
                    <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Kegiatan -->
            <div class="space-y-2">
                <label for="date" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Tanggal Kegiatan</label>
                <input type="date" name="date" id="date" value="{{ $dateValue }}" required
                    class="w-full px-4 py-2.5 bg-white border @error('date') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">
                @error('date')
                    <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam Mulai & Selesai Kegiatan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="start_time" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Jam Mulai Kegiatan</label>
                    <input type="time" name="start_time" id="start_time" value="{{ $startValue }}" required
                        class="w-full px-4 py-2.5 bg-white border @error('start_time') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">
                    @error('start_time')
                        <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="end_time" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Jam Selesai Kegiatan</label>
                    <input type="time" name="end_time" id="end_time" value="{{ $endValue }}" required
                        class="w-full px-4 py-2.5 bg-white border @error('end_time') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">
                    @error('end_time')
                        <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kontrol Absensi -->
            <div class="pt-3 border-t border-slate-100 space-y-4">
                <div class="p-3.5 bg-blue-50/60 border border-blue-100 rounded-xl">
                    <p class="text-xs font-bold text-blue-800">Kontrol Penuh Absensi</p>
                    <p class="text-[11px] text-blue-700/80 mt-1 leading-relaxed">
                        Tentukan kapan mahasiswa bisa mulai absen dan kapan absensi ditutup.
                        Jika auto-close aktif, sistem menutup absensi otomatis pada waktu tutup.
                        Jika tidak, absensi tetap terbuka sampai pengelola menekan tombol tutup.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="open_at" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Absensi Dibuka</label>
                        <input type="datetime-local" name="open_at" id="open_at" value="{{ $openValue }}"
                            class="w-full px-4 py-2.5 bg-white border @error('open_at') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">
                        @error('open_at')
                            <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="close_at" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Absensi Ditutup</label>
                        <input type="datetime-local" name="close_at" id="close_at" value="{{ $closeValue }}"
                            class="w-full px-4 py-2.5 bg-white border @error('close_at') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">
                        @error('close_at')
                            <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <label class="flex items-start gap-3 p-3.5 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100/70 transition">
                    <input type="hidden" name="auto_close" value="0">
                    <input type="checkbox" name="auto_close" value="1" @if((string) $autoCloseValue === '1') checked @endif
                        class="mt-0.5 w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                    <span>
                        <span class="block text-xs font-bold text-slate-800">Tutup otomatis sesuai jadwal</span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">
                            Nonaktifkan jika absensi harus tetap terbuka sampai ditutup manual oleh pengelola.
                        </span>
                    </span>
                </label>
                @error('auto_close')
                    <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi Kegiatan -->
            <div class="space-y-2">
                <label for="description" class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Deskripsi / Keterangan (Opsional)</label>
                <textarea name="description" id="description" rows="4"
                    placeholder="Masukkan detail tambahan tentang kegiatan ini..."
                    class="w-full px-4 py-2.5 bg-white border @error('description') border-red-400 focus:ring-red-150 focus:border-red-655 @else border-slate-200 focus:ring-blue-150 focus:border-blue-600 @enderror rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 transition-all text-sm font-medium shadow-sm">{{ old('description', $activity?->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 py-2.5 px-6 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition transform active:scale-[0.98] cursor-pointer text-center">
                    {{ $submitLabel }}
                </button>
                <a href="{{ route('admin.activities.index') }}"
                    class="py-2.5 px-6 bg-slate-100 hover:bg-slate-200 border border-slate-200/80 text-slate-700 rounded-xl text-sm font-bold transition text-center cursor-pointer">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('date');
    const startInput = document.getElementById('start_time');
    const endInput = document.getElementById('end_time');
    const openInput = document.getElementById('open_at');
    const closeInput = document.getElementById('close_at');

    if (!dateInput || !startInput || !endInput || !openInput || !closeInput) {
        return;
    }

    let openDirty = false;
    let closeDirty = false;

    openInput.addEventListener('input', function () { openDirty = true; });
    closeInput.addEventListener('input', function () { closeDirty = true; });

    function syncAttendanceWindow() {
        if (!dateInput.value) {
            return;
        }

        if (!openDirty && startInput.value) {
            openInput.value = dateInput.value + 'T' + startInput.value;
        }

        if (!closeDirty && endInput.value) {
            closeInput.value = dateInput.value + 'T' + endInput.value;
        }
    }

    dateInput.addEventListener('change', syncAttendanceWindow);
    startInput.addEventListener('change', syncAttendanceWindow);
    endInput.addEventListener('change', syncAttendanceWindow);
});
</script>

