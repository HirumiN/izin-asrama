    <!-- SECTION 3: TABEL RIWAYAT SEMUA IZIN -->
    <div class="p-6 glass-card border-slate-200/80 space-y-6">
        <div class="pb-3 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-slate-900">Riwayat Seluruh Izin</h2>
            <a href="{{ route('admin.permits.export-csv', request()->query()) }}" download class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition duration-150 shadow-sm w-max">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export CSV
            </a>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('admin.dashboard') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 bg-slate-50 border border-slate-200 rounded-xl shadow-sm">
            <!-- Pencarian -->
            <div>
                <label for="search" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Cari Nama/NIM</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    placeholder="Contoh: Andi"
                    class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-slate-955 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 text-sm shadow-sm">
            </div>

            <!-- Tanggal -->
            <div>
                <label for="date" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Keluar</label>
                <input type="date" name="date" id="date" value="{{ request('date') }}"
                    class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-slate-955 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 text-sm shadow-sm">
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status Izin</label>
                <select name="status" id="status"
                    class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-slate-950 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 text-sm shadow-sm">
                    <option value="">Semua Status</option>
                    <option value="returned_on_time" {{ request('status') === 'returned_on_time' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="returned_late" {{ request('status') === 'returned_late' ? 'selected' : '' }}>Terlambat</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold transition duration-150 text-center shadow-sm">
                    Terapkan Filter
                </button>
                @if(request()->anyFilled(['search', 'date', 'status']))
                    <a href="{{ route('admin.dashboard') }}" class="py-2 px-3 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-lg text-sm font-semibold transition duration-150 text-center shadow-sm">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel Riwayat -->
        <div id="container-history">
            @if($historyPermits->isEmpty())
                <div class="text-center py-6 text-slate-400 text-sm font-medium">
                    Tidak ada data riwayat yang cocok dengan filter.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-650">
                        <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                            <tr>
                                <th class="px-6 py-3">Mahasiswa</th>
                                <th class="px-6 py-3">Jenis</th>
                                <th class="px-6 py-3">Tujuan</th>
                                <th class="px-6 py-3">Keluar</th>
                                <th class="px-6 py-3">Batas Kembali</th>
                                <th class="px-6 py-3">Aktual Kembali</th>
                                <th class="px-6 py-3">Bukti</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80 font-medium">
                            @foreach($historyPermits as $history)
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $history->student->user->name }}</div>
                                        <div class="text-xs text-slate-500 font-medium">NIM: {{ $history->student->nim }}</div>
                                    </td>
                                    <td class="px-6 py-4 capitalize text-slate-800">{{ str_replace('_', ' ', $history->type) }}</td>
                                    <td class="px-6 py-4 text-slate-800">
                                        <div>{{ $history->destination }}</div>
                                        @if($history->admin_note)
                                            <div class="text-[11px] text-slate-500 mt-1 italic flex items-center gap-1 font-medium bg-slate-100/50 border border-slate-200/50 rounded px-1.5 py-0.5 w-max max-w-xs">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3 h-3 text-slate-400 shrink-0">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                                                </svg>
                                                <span class="truncate" title="{{ $history->admin_note }}">{{ $history->admin_note }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $history->start_time->format('d/m/Y, H:i') }}</td>
                                    <td class="px-6 py-4 text-slate-800">
                                        {{ $history->end_time ? $history->end_time->format('d/m/Y, H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-800">
                                        {{ $history->actual_return_time ? $history->actual_return_time->format('d/m/Y, H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($history->return_photo)
                                            <button type="button"
                                                data-photo-url="{{ route('admin.permits.return-photo', $history) }}"
                                                data-location="{{ $history->return_location }}"
                                                data-name="{{ $history->student->user->name }}"
                                                data-nim="{{ $history->student->nim }}"
                                                onclick="openEvidenceModal(this.dataset.photoUrl, this.dataset.location, this.dataset.name, this.dataset.nim)"
                                                class="px-2.5 py-1 bg-blue-50 border border-blue-150 text-blue-700 rounded-lg text-xs font-bold hover:bg-blue-100 transition duration-150 cursor-pointer">
                                                Lihat Bukti
                                            </button>
                                        @else
                                            <span class="text-slate-400 text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($history->status === 'returned_on_time')
                                            <span class="px-2 py-0.5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded text-[11px] font-bold uppercase">
                                                Tepat Waktu
                                            </span>
                                        @elseif($history->status === 'returned_late')
                                            <span class="px-2 py-0.5 bg-rose-50 border border-rose-100 text-rose-700 rounded text-[11px] font-bold uppercase">
                                                Terlambat
                                            </span>
                                        @elseif($history->status === 'rejected')
                                            <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 text-slate-500 rounded text-[11px] font-bold uppercase">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div class="pt-4">
                    {{ $historyPermits->links() }}
                </div>
            @endif
        </div>
    </div>
