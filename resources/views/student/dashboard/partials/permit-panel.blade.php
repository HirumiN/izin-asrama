            @if($student->isSuspended())
                <!-- KARTU PENANGGUHAN -->
                <div class="p-8 glass-card border-rose-200/60 space-y-6" style="box-shadow: 0 10px 30px rgba(239, 68, 68, 0.08);">
                    <div class="flex items-center justify-between pb-4 border-b border-rose-100">
                        <div>
                            <span class="px-3 py-1 bg-rose-50 border border-rose-100 rounded-full text-rose-600 text-xs font-bold uppercase tracking-wider">
                                Hak Izin Ditangguhkan
                            </span>
                            <h2 class="text-xl font-bold text-slate-900 mt-3">
                                Anda Tidak Dapat Mengajukan Izin
                            </h2>
                        </div>
                        <div class="p-3 bg-rose-50 border border-rose-100 rounded-2xl text-rose-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                        </div>
                    </div>

                    <div class="p-5 bg-rose-50 border border-rose-100 rounded-xl space-y-3">
                        <p class="text-sm text-rose-800 font-semibold leading-relaxed">
                            Hak izin keluar asrama Anda telah <strong>ditangguhkan</strong> oleh sistem karena riwayat keterlambatan kepulangan.
                        </p>
                        <p class="text-xs text-rose-700 font-medium">
                            Ditangguhkan sejak: <strong>{{ $student->suspended_at ? $student->suspended_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}</strong>
                        </p>
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl text-xs text-slate-600 flex items-start gap-2.5 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Untuk mencabut penangguhan, silakan hubungi <strong>pengelola asrama</strong> secara langsung. Pengelola memiliki wewenang untuk mengaktifkan kembali hak izin Anda setelah evaluasi.</span>
                    </div>
                </div>

            @elseif($activePermit)
                <!-- KARTU IZIN AKTIF -->
                <div class="p-8 glass-card glow-blue border-blue-200/60 space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-200/80">
                        <div>
                            <span class="px-3 py-1 bg-blue-50 border border-blue-100 rounded-full text-blue-600 text-xs font-bold uppercase tracking-wider">
                                Izin Izin Aktif / Sedang Keluar
                            </span>
                            <h2 class="text-xl font-bold text-slate-900 mt-3">
                                <strong class="text-blue-600">{{ $student->user->name }}</strong> Izin {{ ucfirst($activePermit->type) }} ke {{ $activePermit->destination }}
                            </h2>
                        </div>
                        <div class="p-3 bg-blue-50 border border-blue-100 rounded-2xl text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 15l3-3m0 0l-3-3m3 3h-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Waktu Keluar</p>
                            <p class="text-base font-bold text-slate-800 mt-1">
                                {{ $activePermit->start_time->translatedFormat('d F Y, H:i') }} WIB
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Batas Waktu Kembali</p>
                            <p class="text-base font-bold text-rose-600 mt-1">
                                {{ $activePermit->end_time->translatedFormat('d F Y, H:i') }} WIB
                            </p>
                        </div>
                    </div>

                    @if($activePermit->type === 'pesiar')
                        <!-- Countdown Timer Interaktif untuk Pesiar -->
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200/60 flex flex-col items-center justify-center text-center">
                            <span class="text-xs text-slate-500 uppercase tracking-wider mb-2 font-semibold">Sisa Waktu Kembali</span>
                            <div class="flex gap-4 text-slate-800 font-bold" id="countdown-wrapper">
                                <div class="flex flex-col">
                                    <span class="text-3xl md:text-4xl" id="cd-hours">00</span>
                                    <span class="text-[10px] text-slate-400 uppercase mt-1">Jam</span>
                                </div>
                                <span class="text-3xl md:text-4xl text-slate-300">:</span>
                                <div class="flex flex-col">
                                    <span class="text-3xl md:text-4xl" id="cd-minutes">00</span>
                                    <span class="text-[10px] text-slate-400 uppercase mt-1">Menit</span>
                                </div>
                                <span class="text-3xl md:text-4xl text-slate-300">:</span>
                                <div class="flex flex-col">
                                    <span class="text-3xl md:text-4xl" id="cd-seconds">00</span>
                                    <span class="text-[10px] text-slate-400 uppercase mt-1">Detik</span>
                                </div>
                            </div>
                            <p class="text-xs text-blue-600 mt-4 font-semibold" id="curfew-notice">
                                *Harap kembali dan melapor sebelum jam malam.
                            </p>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const endTime = new Date("{{ $activePermit->end_time->toIso8601String() }}").getTime();
                                
                                function updateCountdown() {
                                    const now = new Date().getTime();
                                    const distance = endTime - now;
                                    
                                    if (distance < 0) {
                                        document.getElementById('countdown-wrapper').innerHTML = "<span class='text-2xl text-rose-600 font-extrabold'>WAKTU TELAH HABIS / TERLAMBAT</span>";
                                        document.getElementById('curfew-notice').innerHTML = "<span class='text-rose-500 font-semibold'>Segera lapor kembali ke pengelola asrama untuk meminimalkan sanksi!</span>";
                                        return;
                                    }
                                    
                                    const hours = Math.floor(distance / (1000 * 60 * 60));
                                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                    
                                    document.getElementById('cd-hours').innerText = String(hours).padStart(2, '0');
                                    document.getElementById('cd-minutes').innerText = String(minutes).padStart(2, '0');
                                    document.getElementById('cd-seconds').innerText = String(seconds).padStart(2, '0');
                                }
                                
                                updateCountdown();
                                setInterval(updateCountdown, 1000);
                            });
                        </script>
                    @else
                        <!-- Catatan Bermalam -->
                        <div class="p-4 bg-blue-50 border border-blue-150 rounded-xl text-xs text-blue-850 font-medium">
                            <strong>Izin Bermalam Aktif:</strong> Anda diizinkan untuk menginap di luar asrama hingga tanggal pengembalian di atas. Pastikan membawa berkas izin jika sewaktu-waktu diperlukan dan lapor kembali saat tiba di asrama.
                        </div>
                    @endif

                    @if($activePermit->admin_note)
                        <div class="p-4 bg-emerald-50 border border-emerald-150 rounded-xl text-xs text-emerald-850 font-medium">
                            <strong>Catatan Pengelola:</strong> "{{ $activePermit->admin_note }}"
                        </div>
                    @endif

                    <!-- Tombol Lapor Kembali Mandiri -->
                    <div class="pt-6 border-t border-slate-100 flex justify-center">
                        <button type="button" onclick="openReturnModal()" class="w-full px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition duration-150 transform active:scale-[0.98] flex items-center justify-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                            Lapor Kembali ke Asrama (Ambil Foto Selfie)
                        </button>
                    </div>
                </div>

            @elseif($pendingPermit)
                <!-- KARTU MENUNGGU PERSETUJUAN -->
                <div class="p-8 glass-card glow-blue border-blue-200/60 space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-200/80">
                        <div>
                            <span class="px-3 py-1 bg-blue-50 border border-blue-100 rounded-full text-blue-600 text-xs font-bold uppercase tracking-wider">
                                Menunggu Persetujuan
                            </span>
                            <h2 class="text-xl font-bold text-slate-900 mt-3">
                                Pengajuan Izin {{ ucfirst($pendingPermit->type) }}
                            </h2>
                        </div>
                        <div class="p-3 bg-blue-50 border border-blue-100 rounded-2xl text-blue-600 animate-pulse">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-slate-500 font-semibold">Tujuan</p>
                            <p class="font-bold text-slate-800 mt-1">{{ $pendingPermit->destination }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500 font-semibold">Waktu Keluar</p>
                            <p class="font-bold text-slate-800 mt-1">
                                {{ $pendingPermit->start_time->translatedFormat('d F Y, H:i') }} WIB
                            </p>
                        </div>
                        @if(str_starts_with($pendingPermit->type, 'bermalam'))
                            <div>
                                <p class="text-slate-500 font-semibold">Rencana Kembali</p>
                                <p class="font-bold text-slate-800 mt-1">
                                    {{ $pendingPermit->plannedEndTime()?->translatedFormat('d F Y') ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-slate-500 font-semibold">Alasan</p>
                                <p class="font-bold text-slate-800 mt-1">{{ $pendingPermit->reason }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl text-xs text-slate-600 flex items-center gap-2 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-blue-600 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pengajuan Anda telah masuk ke sistem pengelola. Harap tunggu konfirmasi atau hubungi pembina asrama untuk persetujuan.</span>
                    </div>
                </div>

            @else
                <!-- FORM PENGAJUAN IZIN BARU -->
                <div class="p-8 glass-card glow-blue space-y-6">
                    <div class="pb-4 border-b border-slate-200">
                        <h2 class="text-xl font-bold text-slate-900">Ajukan Izin Keluar Asrama</h2>
                        <p class="text-sm text-slate-500 mt-1">Pilih jenis izin dan lengkapi detail formulir di bawah ini.</p>
                    </div>

                    <!-- Pilihan Tab Jenis Izin -->
                    <div class="flex flex-col sm:flex-row p-1 bg-slate-100 rounded-xl border border-slate-200 gap-1">
                        <button type="button" onclick="setIzinType('pesiar')" id="tab-pesiar"
                            class="flex-1 py-2.5 px-3 text-sm font-bold rounded-lg transition duration-200 text-white bg-blue-600 shadow-sm">
                            Izin Pesiar (Hari yang Sama)
                        </button>
                        <button type="button" onclick="setIzinType('bermalam')" id="tab-bermalam"
                            class="flex-1 py-2.5 px-3 text-sm font-bold rounded-lg transition duration-200 text-slate-500 hover:text-slate-800">
                            Izin Bermalam (Menginap)
                        </button>
                        <a href="{{ route('student.holiday-checkin.index') }}"
                            class="flex-1 py-2.5 px-3 text-sm font-bold rounded-lg transition duration-200 text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-center">
                            Pulang Liburan
                        </a>
                    </div>

                    <!-- Form Input -->
                    <form action="{{ route('student.permits.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="type" id="input-type" value="pesiar">

                        <!-- Bidang khusus Bermalam: Tipe Bermalam -->
                        <div id="wrapper-bermalam-type" class="hidden">
                            <label for="bermalam_type" class="block text-sm font-semibold text-slate-700">Jenis Izin Bermalam</label>
                            <select id="bermalam_type" onchange="updateBermalamType(this.value)"
                                class="w-full mt-1 px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-955 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm cursor-pointer">
                                <option value="bermalam_biasa">Reguler (Jumat Sore s/d Senin Pagi)</option>
                                <option value="bermalam_urgensi">Urgent (Kepentingan Mendesak)</option>
                            </select>
                        </div>

                        <!-- Tujuan -->
                        <div>
                            <label for="destination" class="block text-sm font-semibold text-slate-700">Tujuan Kepergian</label>
                            <input type="text" name="destination" id="destination" required
                                value="{{ old('destination') }}"
                                class="w-full mt-1 px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-955 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm"
                                placeholder="Contoh: Toko Buku, Stasiun, Rumah Keluarga">
                        </div>

                        <!-- Grid Tanggal & Jam Keluar -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="start_time" class="block text-sm font-semibold text-slate-700" id="label-start-time">
                                    Waktu / Jam Keluar
                                </label>
                                <input type="datetime-local" name="start_time" id="start_time" required
                                    value="{{ old('start_time', \Carbon\Carbon::now()->format('Y-m-d\TH:i')) }}"
                                    class="w-full mt-1 px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-955 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm">
                            </div>

                            <!-- Bidang khusus Bermalam: Tanggal Kembali -->
                            <div id="wrapper-end-time" class="hidden">
                                <label for="end_time" class="block text-sm font-semibold text-slate-700">Rencana Kembali (Maks. Jam {{ config('asrama.bermalam.return_time', '06:30') }})</label>
                                <input type="date" name="end_time" id="end_time"
                                    value="{{ old('end_time') }}"
                                    class="w-full mt-1 px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-955 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm">
                            </div>
                        </div>

                        <!-- Bidang khusus Bermalam: Alasan -->
                        <div id="wrapper-reason" class="hidden">
                            <label for="reason" class="block text-sm font-semibold text-slate-700">Alasan Bermalam</label>
                            <textarea name="reason" id="reason" rows="3"
                                class="w-full mt-1 px-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-955 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200 text-sm shadow-sm"
                                placeholder="Sebutkan alasan penting Anda harus bermalam di luar asrama...">{{ old('reason') }}</textarea>
                        </div>

                        <!-- Button Kirim -->
                        <div>
                            <button type="submit"
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition duration-250 transform active:scale-[0.98]">
                                Kirim Pengajuan Izin
                            </button>
                        </div>
                    </form>
                </div>

                <script>
                    function setIzinType(type) {
                        const tabPesiar = document.getElementById('tab-pesiar');
                        const tabBermalam = document.getElementById('tab-bermalam');
                        const inputType = document.getElementById('input-type');
                        const labelStartTime = document.getElementById('label-start-time');
                        const wrapperEndTime = document.getElementById('wrapper-end-time');
                        const wrapperReason = document.getElementById('wrapper-reason');
                        const wrapperBermalamType = document.getElementById('wrapper-bermalam-type');
                        const bermalamTypeSelect = document.getElementById('bermalam_type');

                        if (type === 'pesiar') {
                            inputType.value = 'pesiar';

                            tabPesiar.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
                            tabPesiar.classList.remove('text-slate-500');
                            
                            tabBermalam.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
                            tabBermalam.classList.add('text-slate-500');

                            labelStartTime.innerText = "Waktu / Jam Keluar";
                            wrapperBermalamType.classList.add('hidden');
                            wrapperEndTime.classList.add('hidden');
                            wrapperReason.classList.add('hidden');
                            
                            document.getElementById('end_time').required = false;
                            document.getElementById('reason').required = false;
                        } else {
                            tabBermalam.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
                            tabBermalam.classList.remove('text-slate-500');
                            
                            tabPesiar.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
                            tabPesiar.classList.add('text-slate-500');

                            wrapperBermalamType.classList.remove('hidden');
                            updateBermalamType(bermalamTypeSelect.value);
                        }
                    }

                    function updateBermalamType(val) {
                        const inputType = document.getElementById('input-type');
                        const labelStartTime = document.getElementById('label-start-time');
                        const wrapperEndTime = document.getElementById('wrapper-end-time');
                        const wrapperReason = document.getElementById('wrapper-reason');

                        inputType.value = val;

                        if (val === 'bermalam_biasa') {
                            labelStartTime.innerText = "Tanggal & Jam Keluar (Mulai Jumat)";
                            wrapperEndTime.classList.add('hidden'); // Disembunyikan karena dikunci ke Senin otomatis
                            wrapperReason.classList.remove('hidden');

                            document.getElementById('end_time').required = false;
                            document.getElementById('reason').required = true;
                        } else if (val === 'bermalam_urgensi') {
                            labelStartTime.innerText = "Tanggal & Jam Keluar";
                            wrapperEndTime.classList.remove('hidden');
                            wrapperReason.classList.remove('hidden');

                            document.getElementById('end_time').required = true;
                            document.getElementById('reason').required = true;
                        }
                    }

                    // Menjaga input tipe jika terjadi validasi error
                    @if(old('type') === 'bermalam_biasa' || old('type') === 'bermalam_urgensi')
                        document.getElementById('bermalam_type').value = '{{ old('type') }}';
                        setIzinType('bermalam');
                    @else
                        setIzinType('pesiar');
                    @endif
                </script>
            @endif
