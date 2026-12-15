@extends('layouts.app')

@section('title', 'Lapor Tiba')
@section('page_title', 'Lapor Tiba')

@section('content')
<div class="space-y-6">


    <div class="p-6 md:p-8 glass-card glow-blue space-y-5">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <span class="px-3 py-1 bg-blue-50 border border-blue-100 rounded-full text-blue-600 text-xs font-bold uppercase tracking-wider">Kontrol Admin</span>
                <h2 class="text-2xl font-bold text-slate-900 mt-3">Lapor Tiba</h2>
                <p class="text-sm text-slate-500 mt-1">Buka/tutup periode, pantau status mahasiswa (masih di asrama / pending / sudah sampai), dan verifikasi bukti foto + GPS.</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 bg-slate-50 border border-slate-200 rounded-2xl">
            <div class="min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-sm font-bold text-slate-900">Periode</h3>
                    @if($selectedWindow)
                        <span class="text-xs text-slate-500 truncate">{{ $selectedWindow->name }}</span>
                        @if($selectedWindow->is_open)
                            <span class="px-2 py-0.5 bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px] font-bold rounded-full">Dibuka</span>
                        @else
                            <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 text-slate-600 text-[11px] font-bold rounded-full">Ditutup</span>
                        @endif
                    @else
                        <span class="text-xs text-slate-500">Belum ada periode</span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if($windows->count() > 1)
                    <form method="GET" action="{{ route('admin.holiday-checkins.index') }}">
                        <select name="window_id" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer max-w-[220px]">
                            @foreach($windows as $w)
                                <option value="{{ $w->id }}" {{ $selectedWindow && $selectedWindow->id === $w->id ? 'selected' : '' }}>
                                    {{ $w->start_date?->format('d/m/y') }}-{{ $w->end_date?->format('d/m/y') }}{{ $w->is_open ? ' (buka)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
                @if($selectedWindow)
                    @if($selectedWindow->is_open)
                        <form action="{{ route('admin.holiday-checkins.windows.close', $selectedWindow) }}" method="POST" onsubmit="return confirm('Tutup periode ini? Mahasiswa tidak bisa mulai pelaporan baru dari periode aktif, tetapi yang masih perlu melapor tetap bisa mengirim bukti.');">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-xs font-bold rounded-lg text-white" style="background-color:#dc2626;color:#fff;">Tutup</button>
                        </form>
                    @else
                        <form action="{{ route('admin.holiday-checkins.windows.open', $selectedWindow) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-xs font-bold rounded-lg text-white" style="background-color:#059669;color:#fff;">Buka</button>
                        </form>
                    @endif
                    <form action="{{ route('admin.holiday-checkins.windows.destroy', $selectedWindow) }}" method="POST" onsubmit="return confirm('Hapus periode ini? Data check-in periode ini juga akan terhapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 text-xs font-bold rounded-lg border border-rose-200 text-rose-700 bg-rose-50 hover:bg-rose-100">Hapus</button>
                    </form>
                @endif
                <button type="button" id="btn-open-holiday-window-modal" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow-sm whitespace-nowrap" style="background-color:#2563eb;color:#fff;">+ Buat Periode</button>
            </div>
        </div>

        <form id="holiday-window-create-form" action="{{ route('admin.holiday-checkins.windows.store') }}" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="start_date" id="holiday_start_date">
            <input type="hidden" name="end_date" id="holiday_end_date">
        </form>
        @error('start_date')
            <p class="text-xs text-rose-600 font-semibold -mt-2">{{ $message }}</p>
        @enderror
        @error('end_date')
            <p class="text-xs text-rose-600 font-semibold -mt-2">{{ $message }}</p>
        @enderror
    </div>

    @if($selectedWindow)
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3">
            <div class="p-3 sm:p-4 bg-white border border-slate-200 rounded-xl shadow-sm min-w-0">
                <p class="text-[10px] sm:text-[11px] uppercase tracking-wide text-slate-500 font-semibold truncate">Total</p>
                <p class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-white border border-slate-200 rounded-xl shadow-sm min-w-0">
                <p class="text-[10px] sm:text-[11px] uppercase tracking-wide text-slate-500 font-semibold truncate">Di Asrama</p>
                <p class="text-xl sm:text-2xl font-bold text-slate-700 mt-1">{{ $stats['di_asrama'] }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-blue-50 border border-blue-100 rounded-xl shadow-sm min-w-0">
                <p class="text-[10px] sm:text-[11px] uppercase tracking-wide text-blue-700 font-semibold truncate">Pending</p>
                <p class="text-xl sm:text-2xl font-bold text-blue-700 mt-1">{{ $stats['pending'] }}</p>
            </div>
            <div class="p-3 sm:p-4 bg-emerald-50 border border-emerald-100 rounded-xl shadow-sm min-w-0">
                <p class="text-[10px] sm:text-[11px] uppercase tracking-wide text-emerald-700 font-semibold truncate">Sampai</p>
                <p class="text-xl sm:text-2xl font-bold text-emerald-700 mt-1">{{ $stats['sudah_sampai'] }}</p>
            </div>
        </div>

        <div class="glass-card border-slate-200/80 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h3 class="text-lg font-bold text-slate-900 truncate">Data Check-in: {{ $selectedWindow->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Status default “Masih di Asrama” sampai mahasiswa mengirim bukti sudah sampai tujuan.
                        @if($selectedWindow->start_date || $selectedWindow->end_date)
                            <span class="text-slate-400">•</span>
                            {{ $selectedWindow->start_date?->format('d M Y') ?? '-' }} - {{ $selectedWindow->end_date?->format('d M Y') ?? '-' }}
                        @endif
                    </p>
                </div>
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('admin.holiday-checkins.export-csv', ['window_id' => $selectedWindow->id]) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50">Export CSV</a>
                    @if($selectedWindow->is_open)
                        <span class="inline-flex items-center px-3 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Periode Dibuka</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold rounded-full">Periode Ditutup</span>
                    @endif
                </div>
            </div>

            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <form method="GET" action="{{ route('admin.holiday-checkins.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="window_id" value="{{ $selectedWindow->id }}">
                    <input type="text" id="hc-search" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIM / kamar..." autocomplete="off"
                        class="flex-1 min-w-0 px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <select id="hc-status" name="status" class="w-44 shrink-0 px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="" {{ !request('status') ? 'selected' : '' }}>Semua Status</option>
                        <option value="di_asrama" {{ request('status') === 'di_asrama' ? 'selected' : '' }}>Masih di Asrama</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="sudah_sampai" {{ request('status') === 'sudah_sampai' ? 'selected' : '' }}>Sudah Sampai</option>
                    </select>
                    <button type="submit" class="shrink-0 px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700" style="background-color:#2563eb;color:#fff;">Filter</button>
                    <a href="{{ route('admin.holiday-checkins.index', ['window_id' => $selectedWindow->id]) }}" class="shrink-0 px-4 py-2.5 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg text-sm font-semibold">Reset</a>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                        <tr>
                            <th class="px-6 py-3.5 whitespace-nowrap">Mahasiswa</th>
                            <th class="px-6 py-3.5 whitespace-nowrap">NIM / Kamar</th>
                            <th class="px-6 py-3.5 whitespace-nowrap">Status</th>
                            <th class="px-6 py-3.5 whitespace-nowrap">Waktu Lapor</th>
                            <th class="px-6 py-3.5 whitespace-nowrap">Lokasi</th>
                            <th class="px-6 py-3.5 whitespace-nowrap">Bukti</th>
                            <th class="px-6 py-3.5 whitespace-nowrap text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80">
                        @forelse($rows as $row)
                            @php
                                $c = $row->checkin;
                                $status = $row->status === 'berangkat' ? 'di_asrama' : $row->status;
                                $badge = match($status) {
                                    'di_asrama' => 'bg-slate-100 text-slate-700 border-slate-200',
                                    'pending' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'sudah_sampai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $label = match($status) {
                                    'di_asrama' => 'Masih di Asrama',
                                    'pending' => 'Pending',
                                    'sudah_sampai' => 'Sudah Sampai',
                                    default => $status,
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition duration-150">
                                <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">{{ $row->student->user->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                    <span class="font-semibold">{{ $row->student->nim }}</span>
                                    <span class="text-slate-300 mx-1.5">•</span>
                                    <span class="text-slate-500">{{ $row->student->dorm_room }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $badge }}">{{ $label }}</span>
                                    @if($c?->admin_note && $status === 'di_asrama')
                                        <p class="text-[10px] text-rose-600 mt-1 max-w-[180px] truncate" title="Catatan admin: {{ $c->admin_note }}">Ditolak: {{ $c->admin_note }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-600 text-xs whitespace-nowrap">{{ $c?->arrived_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600 text-xs whitespace-nowrap">
                                    @if($c?->arrival_location)
                                        @php
                                            $loc = $c->arrival_location ?? '';
                                            $addr = '';
                                            if (preg_match('/\(([^)]+)\)\s*$/', $loc, $m)) $addr = $m[1];
                                        @endphp
                                        @if($addr)
                                            <span title="{{ $loc }}">{{ $addr }}</span>
                                        @else
                                            <span class="text-[10px] text-slate-400" title="{{ $loc }}">GPS</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($c?->arrival_photo)
                                        <a href="{{ route('admin.holiday-checkins.photo', $c) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold text-xs underline">Lihat</a>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($c && $status === 'pending')
                                        <div class="flex items-center justify-end gap-2">
                                            <form action="{{ route('admin.holiday-checkins.verify', $c) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold text-white shadow-sm" style="background-color:#059669;color:#fff;">Verifikasi</button>
                                            </form>
                                            <form action="{{ route('admin.holiday-checkins.reject', $c) }}" method="POST" class="flex items-center gap-1" onsubmit="return confirm('Tolak bukti ini? Mahasiswa harus kirim ulang.');">
                                                @csrf
                                                <input type="hidden" name="admin_note" value="">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold text-white shadow-sm" style="background-color:#dc2626;color:#fff;" onclick="const note = prompt('Catatan penolakan (opsional):', 'Foto/GPS tidak jelas'); if(note === null){ event.preventDefault(); return false; } this.form.querySelector('[name=admin_note]').value = note;">Tolak</button>
                                            </form>
                                        </div>
                                    @elseif($c && $status === 'sudah_sampai')
                                        <div class="flex items-center justify-end gap-2">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Terverifikasi</span>
                                            <form action="{{ route('admin.holiday-checkins.reset', $c) }}" method="POST" onsubmit="return confirm('Reset status mahasiswa ini ke Masih di Asrama? Data bukti akan dihapus.');">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border border-slate-200 text-slate-600 bg-white hover:bg-slate-50">Reset</button>
                                            </form>
                                        </div>
                                    @elseif($c && $status === 'di_asrama' && $c->admin_note)
                                        <div class="flex items-center justify-end gap-2">
                                            <form action="{{ route('admin.holiday-checkins.reset', $c) }}" method="POST" onsubmit="return confirm('Reset status mahasiswa ini ke Masih di Asrama bersih?');">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border border-slate-200 text-slate-600 bg-white hover:bg-slate-50">Reset</button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="text-right text-slate-400 text-xs">-</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada data mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($rows instanceof \Illuminate\Contracts\Pagination\Paginator && $rows->hasPages())
                <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/40">
                    {{ $rows->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="p-6 glass-card text-sm text-slate-500">Buat periode lapor tiba terlebih dahulu, lalu buka periodenya agar mahasiswa bisa mulai check-in.</div>
    @endif
</div>

<style>
    .swal-date-picker::-webkit-datetime-edit { display: none; }
    .swal-date-picker::-webkit-date-and-time-value { display: none; }
    .swal-date-picker::-webkit-calendar-picker-indicator { margin: 0; cursor: pointer; }
    .swal-date-picker { color: transparent; }
</style>
<script>
    (function () {
        const btn = document.getElementById('btn-open-holiday-window-modal');
        const form = document.getElementById('holiday-window-create-form');
        const startInput = document.getElementById('holiday_start_date');
        const endInput = document.getElementById('holiday_end_date');
        if (!btn || !form || !startInput || !endInput) return;

        function toDDMMYYYY(isoDate) {
            if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) return '';
            const [y, m, d] = isoDate.split('-');
            return `${d}/${m}/${y}`;
        }

        function maskDateInput(el) {
            let v = el.value.replace(/\D/g, '').slice(0, 8);
            if (v.length >= 5) el.value = v.slice(0,2) + '/' + v.slice(2,4) + '/' + v.slice(4);
            else if (v.length >= 3) el.value = v.slice(0,2) + '/' + v.slice(2);
            else el.value = v;
        }

        function parseDDMMYYYY(value) {
            const m = /^([0-3]\d)\/([01]\d)\/(\d{4})$/.exec((value || '').trim());
            if (!m) return null;
            const iso = `${m[3]}-${m[2]}-${m[1]}`;
            const d = new Date(iso + 'T00:00:00');
            if (Number.isNaN(d.getTime())) return null;
            // validate round-trip
            const [yy, mm, dd] = iso.split('-').map(Number);
            if (d.getFullYear() !== yy || d.getMonth() + 1 !== mm || d.getDate() !== dd) return null;
            return iso;
        }

        btn.addEventListener('click', async function () {
            const todayIso = new Date().toISOString().slice(0, 10);
            const today = toDDMMYYYY(todayIso);
            const { value: formValues, isConfirmed } = await Swal.fire({
                title: 'Buat Periode Libur',
                width: 480,
                padding: '1.5rem',
                html:
                    '<div style="display:grid;gap:14px;text-align:left;margin:0 auto;">' +
                        '<label style="font-size:13px;font-weight:600;color:#475569;">Mulai libur' +
                            '<div style="display:flex;gap:10px;align-items:center;margin-top:8px;">' +
                                '<input id="swal-holiday-start" type="text" inputmode="numeric" placeholder="dd/mm/yyyy" class="swal2-input" style="width:100%;margin:0;height:46px;font-size:15px;" value="' + today + '">' +
                                '<input id="swal-holiday-start-picker" type="date" class="swal-date-picker" style="width:46px;min-width:46px;height:46px;border:1px solid #d1d5db;border-radius:8px;padding:0 10px;cursor:pointer;background:#fff;">' +
                            '</div>' +
                        '</label>' +
                        '<label style="font-size:13px;font-weight:600;color:#475569;">Sampai' +
                            '<div style="display:flex;gap:10px;align-items:center;margin-top:8px;">' +
                                '<input id="swal-holiday-end" type="text" inputmode="numeric" placeholder="dd/mm/yyyy" class="swal2-input" style="width:100%;margin:0;height:46px;font-size:15px;" value="' + today + '">' +
                                '<input id="swal-holiday-end-picker" type="date" class="swal-date-picker" style="width:46px;min-width:46px;height:46px;border:1px solid #d1d5db;border-radius:8px;padding:0 10px;cursor:pointer;background:#fff;">' +
                            '</div>' +
                        '</label>' +
                        '<p style="font-size:12px;color:#64748b;margin:2px 0 0;text-align:center;">Format: dd/mm/yyyy</p>' +
                    '</div>',
                didOpen: () => {
                    const s = document.getElementById('swal-holiday-start');
                    const e = document.getElementById('swal-holiday-end');
                    const sp = document.getElementById('swal-holiday-start-picker');
                    const ep = document.getElementById('swal-holiday-end-picker');
                    [s, e].forEach(el => el && el.addEventListener('input', () => maskDateInput(el)));
                    if (sp) { sp.value = todayIso; sp.addEventListener('change', () => { if (sp.value && s) s.value = toDDMMYYYY(sp.value); }); }
                    if (ep) { ep.value = todayIso; ep.addEventListener('change', () => { if (ep.value && e) e.value = toDDMMYYYY(ep.value); }); }
                },
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Buat',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                preConfirm: () => {
                    const startRaw = document.getElementById('swal-holiday-start').value;
                    const endRaw = document.getElementById('swal-holiday-end').value;
                    const start = parseDDMMYYYY(startRaw);
                    const end = parseDDMMYYYY(endRaw);
                    if (!start || !end) {
                        Swal.showValidationMessage('Format tanggal harus dd/mm/yyyy.');
                        return false;
                    }
                    if (end < start) {
                        Swal.showValidationMessage('Tanggal selesai harus sama atau setelah tanggal mulai.');
                        return false;
                    }
                    return { start: startRaw, end: endRaw };
                }
            });

            if (isConfirmed && formValues) {
                startInput.value = formValues.start;
                endInput.value = formValues.end;
                form.submit();
            }
        });
    })();
</script>
@endsection
