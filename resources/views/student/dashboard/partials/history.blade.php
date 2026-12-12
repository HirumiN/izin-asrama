    <!-- Tabel Riwayat Izin Terdahulu -->
    <div class="p-6 glass-card">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Riwayat Izin Keluar Anda</h3>
        
        @if($historyPermits->isEmpty())
            <div class="text-center py-8 text-slate-400 text-sm font-medium">
                Belum ada riwayat pengajuan izin sebelumnya.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-650">
                    <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                        <tr>
                            <th class="px-6 py-3">Jenis</th>
                            <th class="px-6 py-3">Tujuan</th>
                            <th class="px-6 py-3">Keluar</th>
                            <th class="px-6 py-3">Batas Kembali</th>
                            <th class="px-6 py-3">Aktual Kembali</th>
                            <th class="px-6 py-3">Durasi Telat</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 font-medium">
                        @foreach($historyPermits as $history)
                            <tr class="hover:bg-slate-50/50 transition duration-150">
                                <td class="px-6 py-4 font-bold text-slate-800 capitalize">
                                    {{ str_replace('_', ' ', $history->type) }}
                                </td>
                                <td class="px-6 py-4 text-slate-850">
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
                                <td class="px-6 py-4">
                                    {{ $history->start_time->format('d/m/Y, H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $history->end_time ? $history->end_time->format('d/m/Y, H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $history->actual_return_time ? $history->actual_return_time->format('d/m/Y, H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($history->status === 'returned_late')
                                        <span class="text-rose-600 font-bold">{{ $history->lateness_duration }} Menit</span>
                                    @elseif($history->status === 'returned_on_time')
                                        <span class="text-emerald-600 font-medium">-</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($history->status === 'returned_on_time')
                                        <span class="px-2 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-md text-[11px] font-bold uppercase">
                                            Tepat Waktu
                                        </span>
                                    @elseif($history->status === 'returned_late')
                                        <span class="px-2 py-1 bg-rose-50 border border-rose-100 text-rose-700 rounded-md text-[11px] font-bold uppercase">
                                            Terlambat
                                        </span>
                                    @elseif($history->status === 'rejected')
                                        <span class="px-2 py-1 bg-slate-100 border border-slate-200 text-slate-500 rounded-md text-[11px] font-bold uppercase">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
