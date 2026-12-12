    <!-- Tabel Riwayat Absensi Kegiatan Kustom -->
    <div class="p-6 glass-card">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Riwayat Absensi Kegiatan Asrama</h3>
        
        @if($activityAttendances->isEmpty())
            <div class="text-center py-8 text-slate-400 text-sm font-medium">
                Belum ada catatan absensi kegiatan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-650">
                    <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                        <tr>
                            <th class="px-6 py-3">Nama Kegiatan</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Status Kehadiran</th>
                            <th class="px-6 py-3">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 font-medium">
                        @foreach($activityAttendances as $att)
                            <tr class="hover:bg-slate-50/50 transition duration-150">
                                <td class="px-6 py-4 font-bold text-slate-800">
                                    {{ $att->activity->name }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 font-semibold">
                                    {{ \Carbon\Carbon::parse($att->activity->date)->translatedFormat('d F Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($att->status === 'hadir')
                                        <span class="px-2.5 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-md text-[11px] font-bold uppercase">
                                            Hadir
                                        </span>
                                    @elseif($att->status === 'sakit')
                                        <span class="px-2.5 py-1 bg-amber-50 border border-amber-100 text-amber-700 rounded-md text-[11px] font-bold uppercase">
                                            Sakit
                                        </span>
                                    @elseif($att->status === 'izin')
                                        <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-600 rounded-md text-[11px] font-bold uppercase">
                                            Izin
                                        </span>
                                    @elseif($att->status === 'alpa')
                                        <span class="px-2.5 py-1 bg-rose-50 border border-rose-100 text-rose-700 rounded-md text-[11px] font-bold uppercase">
                                            Alpa
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-500 italic text-xs">
                                    {{ $att->notes ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
