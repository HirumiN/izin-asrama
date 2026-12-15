@extends('layouts.app')

@section('title', 'Lapor Tiba')
@section('page_title', 'Lapor Tiba')

@section('content')
<div class="space-y-6">


    <div class="p-6 md:p-8 glass-card glow-blue space-y-6">
        <div class="pb-5 border-b border-slate-200">
            <span class="px-3 py-1 bg-blue-50 border border-blue-100 rounded-full text-blue-600 text-xs font-bold uppercase tracking-wider">
                Bukti Sudah Sampai Tujuan
            </span>
            <h2 class="text-2xl font-bold text-slate-900 mt-3">Check-in Sampai Rumah</h2>
            <p class="text-sm text-slate-500 mt-1">Laporkan keberangkatan dan kirim bukti foto saat sudah sampai rumah. Foto diambil langsung dari kamera (tanpa upload) dengan GPS dan waktu otomatis.</p>
        </div>

        @php
            $status = $checkin?->status ?? 'di_asrama';
            $isOpen = (bool) ($window?->is_open);
        @endphp

        @if(!$window)
            <div class="p-6 bg-slate-50 border border-slate-200 rounded-2xl text-center">
                <div class="mx-auto w-14 h-14 bg-slate-100 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Menu Belum Tersedia</h3>
                <p class="text-sm text-slate-500 mt-1">Admin belum membuka periode lapor tiba. Menu ini akan aktif setelah admin membuka akses.</p>
            </div>
        @elseif(!$isOpen && $status === 'di_asrama')
            <div class="p-6 bg-amber-50 border border-amber-200 rounded-2xl text-center">
                <div class="mx-auto w-14 h-14 bg-amber-100 border border-amber-200 rounded-2xl flex items-center justify-center text-amber-600 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Menu Terkunci</h3>
                <p class="text-sm text-slate-600 mt-1">Periode <strong>{{ $window->name }}</strong> sedang ditutup. Tunggu admin membuka akses lapor tiba.</p>
            </div>
        @else
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Periode</p>
                    <p class="text-sm font-bold text-slate-800 mt-1">{{ $window->name }}</p>
                    @if($window->start_date || $window->end_date)
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $window->start_date?->translatedFormat('d M Y') ?? '-' }} - {{ $window->end_date?->translatedFormat('d M Y') ?? '-' }}
                        </p>
                    @endif
                </div>
                <div>
                    @if($isOpen)
                        <span class="px-3 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Dibuka Admin</span>
                    @else
                        <span class="px-3 py-1 bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold rounded-full">Ditutup Admin</span>
                    @endif
                </div>
            </div>

            <!-- Status Tracker -->
            @php
                $displayStatus = $status === 'berangkat' ? 'di_asrama' : $status;
                $steps = [
                    ['key' => 'di_asrama', 'label' => 'Masih di Asrama'],
                    ['key' => 'pending', 'label' => 'Pending'],
                    ['key' => 'sudah_sampai', 'label' => 'Sudah Sampai'],
                ];
                $order = ['di_asrama' => 1, 'pending' => 2, 'sudah_sampai' => 3];
                $currentOrder = $order[$displayStatus] ?? 1;
            @endphp
            <div class="px-2 py-4">
                <div class="flex items-start">
                    @foreach($steps as $i => $step)
                        @php
                            $stepOrder = $order[$step['key']];
                            $done = $currentOrder > $stepOrder;
                            $current = $displayStatus === $step['key'];
                        @endphp
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center">
                                <div class="w-full h-0.5 {{ $i === 0 ? 'bg-transparent' : (($currentOrder >= $stepOrder) ? 'bg-blue-600' : 'bg-slate-200') }}"></div>
                                <div class="w-3.5 h-3.5 rounded-full shrink-0 border-2 {{ $current ? 'bg-blue-600 border-blue-600 ring-4 ring-blue-100' : ($done ? 'bg-blue-600 border-blue-600' : 'bg-white border-slate-300') }}"></div>
                                <div class="w-full h-0.5 {{ $i === count($steps) - 1 ? 'bg-transparent' : (($currentOrder > $stepOrder) ? 'bg-blue-600' : 'bg-slate-200') }}"></div>
                            </div>
                            <p class="mt-2 text-[11px] sm:text-xs text-center font-semibold leading-snug {{ $current ? 'text-blue-700' : ($done ? 'text-slate-700' : 'text-slate-400') }}">
                                {{ $step['label'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($displayStatus === 'di_asrama')
                <div class="p-6 bg-white border border-slate-200 rounded-2xl space-y-4" id="lapor-tiba-form">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Status: Masih di Asrama</h3>
                        <p class="text-sm text-slate-600 mt-1">Jika Anda sudah sampai tujuan, langsung kirim bukti di bawah ini.</p>
                    </div>

                    @if($checkin?->admin_note)
                        <div class="p-4 bg-rose-50 border border-rose-100 rounded-xl text-sm text-rose-800">
                            <p class="font-bold">Bukti sebelumnya ditolak admin.</p>
                            <p class="mt-1">Catatan: {{ $checkin->admin_note }}</p>
                            <p class="mt-1 text-rose-700">Silakan ambil dan kirim ulang bukti yang jelas.</p>
                        </div>
                    @endif

                    @if(!$isOpen && !$checkin)
                        <p class="text-sm font-semibold text-amber-700">Periode sudah ditutup admin, Anda belum bisa mengirim bukti.</p>
                    @else
                        @if(!$isOpen)
                            <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl text-sm text-amber-800 font-medium">
                                Periode sudah ditutup admin, tetapi Anda masih bisa mengirim bukti untuk menyelesaikan pelaporan ini.
                            </div>
                        @endif

                        <div class="border-t border-slate-100 pt-5 space-y-4">
                            <div>
                                <h4 class="text-base font-bold text-slate-900">Lapor Tiba</h4>
                                <p class="text-sm text-slate-500 mt-1">Tekan tombol di bawah saat Anda sudah sampai tujuan untuk mengisi bukti foto dan GPS.</p>
                            </div>

                            <button type="button" id="btn-open-arrival-form" onclick="openArrivalForm()" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition" style="background-color:#2563eb;color:#fff;">
                                Lapor Tiba
                            </button>

                            <div id="arrival-form-wrap" class="hidden space-y-4">
                                <div id="gps-status" class="p-3 rounded-xl border flex items-center gap-2.5 text-sm font-semibold transition duration-150 bg-amber-50 border-amber-100 text-amber-800">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                    </span>
                                    <span id="gps-text">Mencari lokasi GPS...</span>
                                </div>
                                <p class="text-[11px] text-slate-500 -mt-2">Catatan: nama desa/kabupaten dari GPS bersifat perkiraan (sekitar lokasi), bukan alamat pasti.</p>

                                <div class="relative w-full max-w-xl aspect-video rounded-2xl bg-black overflow-hidden shadow-inner border border-slate-200">
                                    <video id="webcam-preview" autoplay playsinline class="w-full h-full object-cover"></video>
                                    <canvas id="photo-canvas" class="hidden"></canvas>
                                    <img id="captured-preview" class="hidden w-full h-full object-cover" alt="Captured Preview">
                                    <div id="camera-loading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900 text-white gap-2">
                                        <svg class="animate-spin h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span class="text-xs font-semibold text-slate-300">Memulai kamera...</span>
                                    </div>
                                </div>

                                <form id="arrival-form" action="{{ route('student.holiday-checkin.arrive') }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="arrival_photo" id="input-arrival-photo">
                                    <input type="hidden" name="arrival_location" id="input-arrival-location">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <button type="button" id="btn-capture" onclick="capturePhoto()" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition disabled:opacity-50 disabled:cursor-not-allowed" style="background-color:#2563eb;color:#fff;" disabled>
                                            Ambil Foto
                                        </button>
                                        <button type="button" id="btn-retake" onclick="retakePhoto()" class="hidden px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded-xl text-sm font-bold transition">
                                            Foto Ulang
                                        </button>
                                        <button type="submit" id="btn-submit" class="hidden px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md transition" style="background-color:#059669;color:#fff;">
                                            Kirim Bukti Sudah Sampai Tujuan
                                        </button>
                                    </div>
                                    <p class="text-xs text-slate-500">*Tidak bisa upload file. Foto harus diambil langsung dari kamera.</p>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @elseif($displayStatus === 'pending')
                <div class="p-6 bg-white border border-slate-200 rounded-2xl space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">Status: Pending Verifikasi</h3>
                    <p class="text-sm text-slate-600">Bukti sudah dikirim pada <strong>{{ $checkin->arrived_at?->translatedFormat('d F Y, H:i') }} WIB</strong>. Menunggu admin memverifikasi.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl">
                            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Lokasi GPS</p>
                            <p class="text-sm font-medium text-slate-800 mt-2 break-words">{{ $checkin->arrival_location ?: '-' }}</p>
                        </div>
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl">
                            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Waktu Kirim</p>
                            <p class="text-sm font-medium text-slate-800 mt-2">{{ $checkin->arrived_at?->translatedFormat('d F Y, H:i:s') }} WIB</p>
                        </div>
                    </div>
                    @if($checkin->arrival_photo)
                        <div>
                            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-2">Foto Bukti</p>
                            <img src="{{ route('student.holiday-checkin.photo', $checkin) }}" alt="Bukti sampai tujuan" class="max-w-sm w-full rounded-xl border border-slate-200 shadow-sm">
                        </div>
                    @endif
                </div>
            @elseif($displayStatus === 'sudah_sampai')
                <div class="p-6 bg-emerald-50 border border-emerald-200 rounded-2xl space-y-4">
                    <h3 class="text-lg font-bold text-emerald-900">Status: Sudah Sampai (Terverifikasi)</h3>
                    <p class="text-sm text-emerald-800">Bukti lapor tiba Anda sudah diverifikasi admin.</p>
                    <div class="text-sm text-emerald-900 space-y-1">
                        <p><span class="font-semibold">Lapor sampai:</span> {{ $checkin->arrived_at?->translatedFormat('d F Y, H:i') }} WIB</p>
                        <p><span class="font-semibold">Diverifikasi:</span> {{ $checkin->verified_at?->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    @if($checkin->arrival_photo)
                        <div>
                            <p class="text-xs text-emerald-800 font-semibold uppercase tracking-wider mb-2">Foto Bukti</p>
                            <img src="{{ route('student.holiday-checkin.photo', $checkin) }}" alt="Bukti sampai tujuan" class="max-w-sm w-full rounded-xl border border-emerald-200 shadow-sm">
                        </div>
                    @endif
                </div>
            @endif
        @endif
    </div>
</div>

@if($window && in_array($checkin?->status ?? 'di_asrama', ['di_asrama', 'berangkat']) && ($window->is_open || $checkin))
<script>
    let webcamStream = null;
    let gpsReady = false;
    const MAX_PHOTO_BASE64_LENGTH = {{ (int) config('asrama.return_photo.max_base64_length') }};

    function setGpsStatus(type, html) {
        const gpsStatus = document.getElementById('gps-status');
        if (!gpsStatus) return;
        const base = "p-3 rounded-xl border flex items-center gap-2.5 text-sm font-semibold transition duration-150 ";
        if (type === 'ok') gpsStatus.className = base + "bg-emerald-50 border-emerald-100 text-emerald-800";
        else if (type === 'err') gpsStatus.className = base + "bg-rose-50 border-rose-100 text-rose-800";
        else gpsStatus.className = base + "bg-amber-50 border-amber-100 text-amber-800";
        gpsStatus.innerHTML = html;
    }

    async function startCamera() {
        const video = document.getElementById('webcam-preview');
        const cameraLoading = document.getElementById('camera-loading');
        const btnCapture = document.getElementById('btn-capture');
        try {
            webcamStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } },
                audio: false
            });
            video.srcObject = webcamStream;
            cameraLoading.classList.add('hidden');
            if (gpsReady) btnCapture.removeAttribute('disabled');
        } catch (err) {
            console.error(err);
            cameraLoading.innerHTML = '<div class="text-center p-4"><span class="text-rose-400 font-bold text-xs">Kamera gagal dimuat / izin ditolak.</span></div>';
        }
    }

    async function reverseGeocode(lat, lng) {
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return '';
            const data = await res.json();
            const a = data.address || {};
            const desa = a.village || a.hamlet || a.neighbourhood || a.suburb || a.quarter || '';
            const kota = a.city || a.town || a.municipality || a.city_district || a.county || a.regency || '';
            return [desa, kota].filter(Boolean).join(', ');
        } catch (e) {
            console.warn('Reverse geocode gagal:', e);
            return '';
        }
    }

    function startGps() {
        const inputLocation = document.getElementById('input-arrival-location');
        const btnCapture = document.getElementById('btn-capture');
        if (!navigator.geolocation) {
            setGpsStatus('err', '<span class="text-xs">Geolocation tidak didukung browser.</span>');
            inputLocation.value = 'GPS tidak didukung';
            return;
        }
        navigator.geolocation.getCurrentPosition(
            async (position) => {
                const lat = position.coords.latitude.toFixed(6);
                const lng = position.coords.longitude.toFixed(6);
                const base = `Lat: ${lat}, Lng: ${lng}`;
                inputLocation.value = base;
                gpsReady = true;
                setGpsStatus('ok', `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-emerald-600 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg><span class="text-xs">GPS aktif: ${lat}, ${lng}<span id="gps-address-text" class="text-slate-500"> (memuat alamat...)</span></span>`);
                if (webcamStream) btnCapture.removeAttribute('disabled');

                const address = await reverseGeocode(lat, lng);
                if (address) {
                    inputLocation.value = `${base} (${address})`;
                    const addrEl = document.getElementById('gps-address-text');
                    if (addrEl) addrEl.textContent = ` — ${address}`;
                } else {
                    const addrEl = document.getElementById('gps-address-text');
                    if (addrEl) addrEl.textContent = '';
                }
            },
            (error) => {
                console.error(error);
                gpsReady = false;
                inputLocation.value = 'GPS ditolak / tidak aktif';
                setGpsStatus('err', '<span class="text-xs">GPS tidak aktif / izin ditolak. Aktifkan GPS untuk mengirim bukti.</span>');
                btnCapture.setAttribute('disabled', 'true');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    function capturePhoto() {
        const video = document.getElementById('webcam-preview');
        const canvas = document.getElementById('photo-canvas');
        const preview = document.getElementById('captured-preview');
        const inputPhoto = document.getElementById('input-arrival-photo');
        const inputLocation = document.getElementById('input-arrival-location');
        const btnCapture = document.getElementById('btn-capture');
        const btnRetake = document.getElementById('btn-retake');
        const btnSubmit = document.getElementById('btn-submit');

        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Watermark
        const barHeight = Math.round(canvas.height * 0.20);
        ctx.fillStyle = 'rgba(0,0,0,0.62)';
        ctx.fillRect(0, canvas.height - barHeight, canvas.width, barHeight);
        ctx.fillStyle = '#ffffff';
        ctx.textBaseline = 'middle';
        const padding = Math.round(canvas.width * 0.03);
        const fontLarge = Math.max(12, Math.round(canvas.height * 0.038));
        const fontSmall = Math.max(10, Math.round(canvas.height * 0.03));

        const name = @js($student->user->name ?? '-');
        const nim = @js($student->nim ?? '-');
        ctx.font = `bold ${fontLarge}px Arial, sans-serif`;
        ctx.fillText(`${name} (${nim}) - BUKTI SAMPAI TUJUAN`, padding, canvas.height - barHeight + padding * 0.8);

        ctx.font = `${fontSmall}px Arial, sans-serif`;
        const now = new Date();
        const dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        const timeStr = String(now.getHours()).padStart(2,'0') + ':' + String(now.getMinutes()).padStart(2,'0') + ':' + String(now.getSeconds()).padStart(2,'0') + ' WIB';
        ctx.fillText(`${dateStr}, ${timeStr}`, padding, canvas.height - barHeight + padding * 2.1);
        ctx.fillText(`${inputLocation.value || 'GPS tidak terdeteksi'}`, padding, canvas.height - padding * 0.8);

        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        if (dataUrl.length > MAX_PHOTO_BASE64_LENGTH) {
            alert('Ukuran foto terlalu besar. Coba ambil ulang.');
            return;
        }
        inputPhoto.value = dataUrl;
        preview.src = dataUrl;
        preview.classList.remove('hidden');
        video.classList.add('hidden');
        btnCapture.classList.add('hidden');
        btnRetake.classList.remove('hidden');
        btnSubmit.classList.remove('hidden');

        if (webcamStream) {
            webcamStream.getTracks().forEach(t => t.stop());
            webcamStream = null;
        }
    }

    function retakePhoto() {
        const video = document.getElementById('webcam-preview');
        const preview = document.getElementById('captured-preview');
        const inputPhoto = document.getElementById('input-arrival-photo');
        const btnCapture = document.getElementById('btn-capture');
        const btnRetake = document.getElementById('btn-retake');
        const btnSubmit = document.getElementById('btn-submit');
        const cameraLoading = document.getElementById('camera-loading');

        inputPhoto.value = '';
        preview.src = '';
        preview.classList.add('hidden');
        video.classList.remove('hidden');
        cameraLoading.classList.remove('hidden');
        btnCapture.classList.remove('hidden');
        btnCapture.setAttribute('disabled', 'true');
        btnRetake.classList.add('hidden');
        btnSubmit.classList.add('hidden');
        startCamera();
    }

    document.getElementById('arrival-form')?.addEventListener('submit', function(e) {
        const photo = document.getElementById('input-arrival-photo').value;
        const loc = document.getElementById('input-arrival-location').value;
        if (!photo) { e.preventDefault(); alert('Ambil foto bukti terlebih dahulu.'); return; }
        if (!loc || loc.includes('ditolak') || loc.includes('tidak')) { e.preventDefault(); alert('GPS harus aktif.'); return; }
    });

    let arrivalFormOpened = false;
    window.openArrivalForm = function() {
        if (arrivalFormOpened) return;
        arrivalFormOpened = true;
        const wrap = document.getElementById('arrival-form-wrap');
        const btn = document.getElementById('btn-open-arrival-form');
        if (wrap) wrap.classList.remove('hidden');
        if (btn) btn.classList.add('hidden');
        startGps();
        startCamera();
        wrap?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
</script>
@endif
@endsection
