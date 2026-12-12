        <div class="space-y-6">
            <!-- Kegiatan Hari Ini -->
            <div class="p-6 glass-card border-blue-150/60 space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                    Kegiatan Hari Ini
                </h3>

                @if($todayActivities->isEmpty())
                    <p class="text-xs text-slate-500 font-medium">Tidak ada kegiatan terjadwal hari ini.</p>
                @else
                    <div class="space-y-4 divide-y divide-slate-100">
                        @foreach($todayActivities as $activity)
                            @php
                                $attendance = $todayAttendances->get($activity->id);
                                $now = \Carbon\Carbon::now();
                                $startTime = \Carbon\Carbon::parse($activity->start_time);
                                $endTime = \Carbon\Carbon::parse($activity->end_time);
                                $isOpen = $now->between($startTime, $endTime);
                                $isPast = $now->greaterThan($endTime);
                                $isFuture = $now->lessThan($startTime);
                            @endphp
                            <div class="pt-3 first:pt-0 space-y-2.5">
                                <div class="flex justify-between items-start">
                                    <div class="pr-2">
                                        <h4 class="text-xs font-bold text-slate-800 break-words leading-tight">{{ $activity->name }}</h4>
                                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">
                                            Batas Absen: {{ $startTime->format('H:i') }} - {{ $endTime->format('H:i') }}
                                        </p>
                                    </div>
                                    
                                    <div class="shrink-0">
                                        @if($attendance)
                                            @if($attendance->status === 'hadir')
                                                <span class="px-2 py-0.5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded text-[10px] font-bold uppercase tracking-wider">
                                                    Hadir
                                                </span>
                                            @elseif($attendance->status === 'sakit')
                                                <span class="px-2 py-0.5 bg-amber-50 border border-amber-100 text-amber-700 rounded text-[10px] font-bold uppercase tracking-wider">
                                                    Sakit
                                                </span>
                                            @elseif($attendance->status === 'izin')
                                                <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">
                                                    Izin
                                                </span>
                                            @elseif($attendance->status === 'alpa')
                                                <span class="px-2 py-0.5 bg-rose-50 border border-rose-100 text-rose-700 rounded text-[10px] font-bold uppercase tracking-wider">
                                                    Alpa
                                                </span>
                                            @endif
                                        @elseif($isPast)
                                            <span class="px-2 py-0.5 bg-rose-50 border border-rose-100 text-rose-700 rounded text-[10px] font-bold uppercase tracking-wider">
                                                Ditutup
                                            </span>
                                        @elseif($isFuture)
                                            <span class="px-2 py-0.5 bg-slate-100 border border-slate-200 text-slate-500 rounded text-[10px] font-bold uppercase tracking-wider">
                                                Belum Buka
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 bg-blue-50 border border-blue-100 text-blue-700 rounded text-[10px] font-bold uppercase tracking-wider animate-pulse">
                                                Buka
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if(!$attendance)
                                    @if($isOpen)
                                        <form action="{{ route('student.activities.attendance', $activity->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                class="w-full py-1.5 px-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[10px] font-bold shadow-sm transition transform active:scale-[0.98] text-center cursor-pointer">
                                                Absen Hadir Mandiri
                                            </button>
                                        </form>
                                    @elseif($isPast)
                                        <p class="text-[9px] text-rose-600 font-semibold italic">* Terlambat, absensi mandiri ditutup.</p>
                                    @elseif($isFuture)
                                        <button disabled 
                                            class="w-full py-1.5 px-3 bg-slate-50 text-slate-400 border border-slate-200 rounded-lg text-[10px] font-bold cursor-not-allowed text-center">
                                            Belum Dimulai
                                        </button>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="p-6 glass-card border-blue-100/80 space-y-4">
                <h3 class="text-lg font-bold text-blue-900 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    Aturan Keluar Asrama
                </h3>
                <ul class="space-y-3 text-xs text-slate-700 list-disc list-inside font-medium">
                    <li>Izin pesiar wajib kembali pada hari yang sama paling lambat pukul <strong class="text-slate-900">{{ config('asrama.pesiar.max_return_time', '22:00') }} WIB</strong>.</li>
                    <li>Izin bermalam wajib kembali paling lambat pukul <strong class="text-slate-900">{{ config('asrama.bermalam.return_time', '06:30') }} WIB</strong> pada tanggal kepulangan yang disetujui (Atau hari Senin untuk Bermalam Biasa).</li>
                    <li>Pelanggaran batas waktu (keterlambatan) akan <strong class="text-rose-600">tercatat otomatis oleh sistem</strong> dan mempengaruhi sanksi asrama.</li>
                    <li>Pastikan melapor kembali ke Pos Asrama dan meminta pengelola untuk <strong class="text-blue-600">melakukan Scan/Lapor Kembali</strong> untuk menyelesaikan izin.</li>
                </ul>
            </div>
        </div>
