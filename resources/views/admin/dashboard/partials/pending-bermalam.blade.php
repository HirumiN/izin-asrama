        <!-- CONTAINER IZIN BERMALAM PENDING -->
        <div id="container-pending-bermalam" class="space-y-4 hidden">
            @if($pendingBermalam->isEmpty())
                <div class="text-center py-8 text-slate-400 text-sm font-medium">
                    Tidak ada pengajuan masuk untuk Izin Bermalam.
                </div>
            @else
                <form action="{{ route('admin.permits.bulk') }}" method="POST" id="bulk-form-pending-bermalam" class="space-y-4">
                    @csrf
                    <input type="hidden" name="action" id="bulk-action-type-bermalam" value="">

                    <!-- Bulk Action Controls -->
                    <div id="bulk-controls-bermalam" class="hidden flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 bg-blue-50 border border-blue-150 rounded-xl transition duration-300">
                        <span class="text-xs font-bold text-blue-800" id="bulk-selected-count-bermalam">0 terpilih</span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="submitBulk('bermalam', 'approve')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                                Setujui Terpilih
                            </button>
                            <button type="button" onclick="submitBulk('bermalam', 'reject')" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                                Tolak Terpilih
                            </button>
                            <button type="button" onclick="confirmBulkDelete('bermalam')" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                                Hapus Terpilih
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-650">
                            <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                                <tr>
                                    <th class="px-4 py-3 w-10">
                                        <input type="checkbox" id="select-all-pending-bermalam" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600 cursor-pointer">
                                    </th>
                                    <th class="px-6 py-3">Mahasiswa</th>
                                    <th class="px-6 py-3">Kamar</th>
                                    <th class="px-6 py-3">Tujuan</th>
                                    <th class="px-6 py-3">Mulai Bermalam</th>
                                    <th class="px-6 py-3">Rencana Kembali</th>
                                    <th class="px-6 py-3">Alasan Bermalam</th>
                                    <th class="px-6 py-3 text-right">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/80 font-medium">
                                @foreach($pendingBermalam as $permit)
                                    <tr class="hover:bg-slate-50/50 transition duration-150">
                                        <td class="px-4 py-4">
                                            <input type="checkbox" name="permit_ids[]" value="{{ $permit->id }}" class="pending-checkbox-bermalam h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600 cursor-pointer">
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-900">{{ $permit->student->user->name }}</div>
                                            <div class="text-xs text-slate-500 font-medium">NIM: {{ $permit->student->nim }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-800">{{ $permit->student->dorm_room }}</td>
                                        <td class="px-6 py-4">
                                            <div class="text-slate-800">{{ $permit->destination }}</div>
                                            <div class="mt-1">
                                                @if($permit->type === 'bermalam_biasa')
                                                    <span class="px-2 py-0.5 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded text-[10px] font-bold uppercase">Biasa</span>
                                                @elseif($permit->type === 'bermalam_urgensi')
                                                    <span class="px-2 py-0.5 bg-amber-50 border border-amber-100 text-amber-700 rounded text-[10px] font-bold uppercase">Urgensi</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">{{ $permit->start_time->format('d/m/Y, H:i') }}</td>
                                        <td class="px-6 py-4 text-slate-800">
                                            {{ $permit->plannedEndTime()?->format('d/m/Y') ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 max-w-xs truncate text-slate-500" title="{{ $permit->reason }}">
                                            {{ $permit->reason ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button" onclick="singleAction('approve', {{ $permit->id }}, 'bermalam')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition duration-150 shadow-md transform active:scale-[0.95]">
                                                    Setujui / ACC
                                                </button>
                                                <button type="button" onclick="singleAction('reject', {{ $permit->id }}, 'bermalam')" class="px-3 py-1.5 bg-white hover:bg-rose-50 hover:text-rose-600 text-slate-700 border border-slate-350 hover:border-rose-200 rounded-lg text-xs font-bold transition duration-150 transform active:scale-[0.95]">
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
                    {{ $pendingBermalam->links() }}
                </div>
            @endif
        </div>
