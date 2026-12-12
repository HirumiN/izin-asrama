        <!-- CONTAINER ACTIVE BERMALAM -->
        <div id="container-active-bermalam" class="space-y-4 hidden">
            @if($activeBermalam->isEmpty())
                <div class="text-center py-8 text-slate-400 text-sm font-medium">
                    Tidak ada mahasiswa bermalam yang sedang keluar saat ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-650">
                        <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                            <tr>
                                <th class="px-6 py-3">Mahasiswa</th>
                                <th class="px-6 py-3">Kamar</th>
                                <th class="px-6 py-3">Tujuan</th>
                                <th class="px-6 py-3">Mulai Bermalam</th>
                                <th class="px-6 py-3">Batas Kembali</th>
                                <th class="px-6 py-3">Status Terkini</th>
                                <th class="px-6 py-3 text-right">Konfirmasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80 font-medium">
                            @foreach($activeBermalam as $permit)
                                @php
                                    $isOverdue = \Carbon\Carbon::now()->greaterThan($permit->end_time);
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition duration-150 {{ $isOverdue ? 'bg-rose-50/50 border-l-4 border-l-rose-500' : '' }}">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $permit->student->user->name }}</div>
                                        <div class="text-xs text-slate-500">NIM: {{ $permit->student->nim }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-800">{{ $permit->student->dorm_room }}</td>
                                    <td class="px-6 py-4">
                                        <div class="text-slate-850">{{ $permit->destination }}</div>
                                        <div class="mt-1">
                                            @if($permit->type === 'bermalam_biasa')
                                                <span class="px-2 py-0.5 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded text-[10px] font-bold uppercase">Biasa</span>
                                            @elseif($permit->type === 'bermalam_urgensi')
                                                <span class="px-2 py-0.5 bg-amber-50 border border-amber-100 text-amber-700 rounded text-[10px] font-bold uppercase">Urgensi</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $permit->start_time->format('d/m/Y, H:i') }}</td>
                                    <td class="px-6 py-4 {{ $isOverdue ? 'text-rose-600 font-bold' : 'text-slate-850' }}">
                                        {{ $permit->end_time->format('d/m/Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($isOverdue)
                                            <span class="px-2.5 py-0.5 bg-rose-50 border border-rose-100 text-rose-700 rounded-full text-xs font-bold animate-pulse">
                                                Terlambat
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 bg-blue-50 border border-blue-100 text-blue-700 rounded-full text-xs font-bold">
                                                Di Luar Asrama
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('admin.permits.return', $permit) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition duration-150 shadow-md">
                                                Lapor Kembali / Scan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination Links -->
                <div class="pt-4 border-t border-slate-100">
                    {{ $activeBermalam->links() }}
                </div>
            @endif
        </div>
