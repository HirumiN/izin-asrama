<!-- MODAL DETAIL BUKTI FOTO & LOKASI -->
<div id="evidence-modal" class="hidden" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 99999; display: none; background-color: rgba(0, 0, 0, 0.75); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);">
    <!-- Close Button -->
    <button type="button" onclick="closeEvidenceModal()" title="Tutup" style="position: fixed; top: 16px; right: 16px; z-index: 100000; padding: 8px; background: rgba(255,255,255,0.15); border-radius: 9999px; border: none; cursor: pointer; color: white; transition: background 0.15s;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 20px; height: 20px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>

    <!-- Card Container -->
    <div id="evidence-modal-card" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0.95); opacity: 0; transition: transform 0.3s ease, opacity 0.3s ease; width: 90%; max-width: 560px; text-align: center;">
        <!-- Foto Preview -->
        <div style="width: 100%; border-radius: 16px; overflow: hidden; background: #000; box-shadow: 0 25px 50px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.1);">
            <img id="evidence-img" src="" alt="Bukti Foto" style="width: 100%; height: auto; max-height: 70vh; object-fit: contain; display: block; margin: 0 auto;">
        </div>

        <!-- Info Detail -->
        <div style="margin-top: 16px;">
            <h3 id="evidence-modal-title" style="font-size: 14px; font-weight: 700; color: #fff; margin: 0 0 4px 0;">Bukti Pulang</h3>
            <p id="evidence-location" style="font-size: 12px; color: #cbd5e1; margin: 0;">-</p>
        </div>
    </div>
</div>

<!-- MODAL CATATAN PERSETUJUAN / PENOLAKAN -->
<div id="action-modal" class="hidden" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 99999; display: none; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);">
    <div id="action-modal-card" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0.95); opacity: 0; transition: transform 0.3s ease, opacity 0.3s ease; width: 92%; max-width: 512px; background: #fff; border-radius: 16px; border: 1px solid rgba(226,232,240,0.8); box-shadow: 0 25px 50px rgba(0,0,0,0.25); overflow: hidden;">
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-slate-150 flex items-center justify-between">
            <h3 id="action-modal-title" class="text-lg font-bold text-slate-900">Konfirmasi Izin</h3>
            <button type="button" onclick="closeActionModal()" class="text-slate-400 hover:text-slate-650 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Content Modal -->
        <div class="p-6 space-y-6">
            <p id="action-modal-desc" class="text-sm text-slate-600 font-medium"></p>
            
            <form id="action-modal-form" method="POST" class="space-y-4">
                @csrf
                <div id="wrapper-custom-return-time" class="hidden">
                    <label for="custom_return_time" class="block text-sm font-semibold text-slate-700">Jam Batas Kembali Pesiar</label>
                    <input type="time" name="custom_return_time" id="custom_return_time" value="{{ $defaultPesiarReturnTime }}"
                        class="w-full mt-1.5 px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-950 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm">
                </div>

                <div id="wrapper-custom-return-date" class="hidden">
                    <label for="custom_return_date" class="block text-sm font-semibold text-slate-700">Tanggal Kembali Bermalam (Opsional)</label>
                    <input type="date" name="custom_return_date" id="custom_return_date"
                        class="w-full mt-1.5 px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-950 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm">
                    <p class="text-[11px] text-slate-500 mt-1">Jika diisi, tanggal kembali mengikuti nilai ini.</p>
                </div>

                <div>
                    <label for="admin_note" id="action-note-label" class="block text-sm font-semibold text-slate-700">Catatan (Opsional)</label>
                    <textarea name="admin_note" id="admin_note" rows="3"
                        class="w-full mt-1.5 px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm"
                        placeholder="Masukkan catatan atau alasan..."></textarea>
                </div>

                <!-- Buttons Group -->
                <div class="flex items-center gap-3">
                    <button type="button" onclick="closeActionModal()" class="flex-1 py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-350 rounded-xl text-sm font-bold transition duration-150 transform active:scale-[0.98] flex items-center justify-center">
                        Batal
                    </button>
                    <button type="submit" id="action-btn-submit" class="flex-1 py-3 px-4 text-white rounded-xl text-sm font-bold shadow-md transition duration-150 transform active:scale-[0.98] flex items-center justify-center">
                        Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
