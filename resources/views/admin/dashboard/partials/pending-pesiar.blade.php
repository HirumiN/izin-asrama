        <!-- CONTAINER IZIN PESIAR PENDING -->
        <div id="container-pending-pesiar" class="space-y-4">
            @if($pendingPesiar->isEmpty())
                <div class="text-center py-8 text-slate-400 text-sm font-medium">
                    Tidak ada pengajuan masuk untuk Izin Pesiar.
                </div>
            @else
                <!-- PENGATURAN BATAS WAKTU KEMBALI PESIAR (DI LUAR MODAL/ACC) -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-slate-50 border border-slate-200/80 rounded-xl shadow-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-600 border border-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="white" class="w-5 h-5 text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <label for="global-pesiar-return-time" class="block text-xs font-bold text-slate-800">Batas Waktu Kembali Pesiar Hari Ini</label>
                            <p class="text-[11px] text-slate-500 font-medium">Batas jam kembali ini akan diterapkan untuk semua persetujuan Izin Pesiar (ACC Mandiri / Bulk).</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <input type="time" id="global-pesiar-return-time" value="{{ $defaultPesiarReturnTime }}" onchange="syncPesiarReturnTime(this.value)"
                            class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-slate-900 font-bold text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none shadow-sm">
                    </div>
                </div>

                <form action="{{ route('admin.permits.bulk') }}" method="POST" id="bulk-form-pending-pesiar" class="space-y-4">
                    @csrf
                    <input type="hidden" name="action" id="bulk-action-type-pesiar" value="">
                    <input type="hidden" name="custom_return_time" id="bulk-pesiar-return-time" value="{{ $defaultPesiarReturnTime }}">

                    <!-- Bulk Action Controls -->
                    <div id="bulk-controls-pesiar" class="hidden flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-blue-50 border border-blue-150 rounded-xl transition duration-300">
                        <div class="flex items-center gap-2.5">
                            <span class="text-xs font-bold text-blue-800" id="bulk-selected-count-pesiar">0 terpilih</span>
                            <span class="text-xs text-blue-700 font-medium bg-blue-100/70 border border-blue-200 rounded-lg px-2.5 py-1">
                                Batas Kembali: <strong id="bulk-display-return-time" class="font-bold text-blue-900">{{ $defaultPesiarReturnTime }} WIB</strong>
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="submitBulk('pesiar', 'approve')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                                Setujui Terpilih
                            </button>
                            <button type="button" onclick="submitBulk('pesiar', 'reject')" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                                Tolak Terpilih
                            </button>
        
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-650">
                            <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                                <tr>
                                    <th class="px-4 py-3 w-10">
                                        <input type="checkbox" id="select-all-pending-pesiar" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600 cursor-pointer">
                                    </th>
                                    <th class="px-6 py-3">Mahasiswa</th>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Tujuan</th>
                                    <th class="px-6 py-3">Waktu Keluar</th>
                                    <th class="px-6 py-3 text-right">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/80 font-medium">
                                @foreach($pendingPesiar as $permit)
                                    <tr class="hover:bg-slate-50/50 transition duration-150">
                                        <td class="px-4 py-4">
                                            <input type="checkbox" name="permit_ids[]" value="{{ $permit->id }}" class="pending-checkbox-pesiar h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600 cursor-pointer">
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-900">{{ $permit->student->user->name }}</div>
                                            <div class="text-xs text-slate-500 font-medium">NIM: {{ $permit->student->nim }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-800">{{ $permit->student->dorm_room }}</td>
                                        <td class="px-6 py-4 text-slate-800">{{ $permit->destination }}</td>
                                        <td class="px-6 py-4">{{ $permit->start_time->format('d/m/Y, H:i') }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button" onclick="singleAction('approve', {{ $permit->id }}, 'pesiar')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition duration-150 shadow-md transform active:scale-[0.95]">
                                                    Setujui / ACC
                                                </button>
                                                <button type="button" onclick="singleAction('reject', {{ $permit->id }}, 'pesiar')" class="px-3 py-1.5 bg-white hover:bg-rose-50 hover:text-rose-600 text-slate-700 border border-slate-350 hover:border-rose-200 rounded-lg text-xs font-bold transition duration-150 transform active:scale-[0.95]">
                                                    Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
                <!-- Pagination Links -->
                <div class="pt-4 border-t border-slate-100">
                    {{ $pendingPesiar->links() }}
                </div>
            @endif
        </div>
