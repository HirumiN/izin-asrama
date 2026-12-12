<script>
    let webcamStream = null;
    let isWithinRange = false;

    // Menghitung jarak antara dua koordinat menggunakan rumus Haversine (dalam meter).
    function getDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000; // Radius bumi dalam meter
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c; // Jarak dalam meter
    }

    const ASRAMA_GEOFENCE = @json(config('asrama.geofence'));
    const PRODITA_LAT = ASRAMA_GEOFENCE.latitude;
    const PRODITA_LNG = ASRAMA_GEOFENCE.longitude;
    const ALLOWED_RADIUS = ASRAMA_GEOFENCE.radius_meters; // meter
    const MAX_PHOTO_BASE64_LENGTH = {{ (int) config('asrama.return_photo.max_base64_length') }};

    function openReturnModal() {
        const modal = document.getElementById('return-modal');
        const card = document.getElementById('return-modal-card');
        
        // Pindahkan modal ke body agar di atas semua elemen (sidebar, navbar)
        document.body.appendChild(modal);

        modal.classList.remove('hidden');
        modal.style.display = 'block';

        setTimeout(() => {
            card.style.transform = 'translate(-50%, -50%) scale(1)';
            card.style.opacity = '1';
        }, 10);

        // Mulai Kamera
        const video = document.getElementById('webcam-preview');
        const cameraLoading = document.getElementById('camera-loading');
        const btnCapture = document.getElementById('btn-capture');

        // Reset status & disable capture button at start
        isWithinRange = false;
        btnCapture.setAttribute('disabled', 'true');

        navigator.mediaDevices.getUserMedia({ 
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false 
        })
        .then(stream => {
            webcamStream = stream;
            video.srcObject = stream;
            cameraLoading.classList.add('hidden');
            if (isWithinRange) {
                btnCapture.removeAttribute('disabled');
            }
        })
        .catch(err => {
            console.error('Kamera gagal dimuat:', err);
            cameraLoading.innerHTML = `
                <div class="text-center p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-rose-500 mx-auto mb-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    </svg>
                    <span class="text-rose-400 font-bold text-xs">Akses Kamera Ditolak / Tidak Ada Kamera</span>
                </div>
            `;
        });

        // Mulai Geolocation
        const gpsStatus = document.getElementById('gps-status');
        const gpsText = document.getElementById('gps-text');
        const inputLocation = document.getElementById('input-return-location');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const distance = getDistance(PRODITA_LAT, PRODITA_LNG, lat, lng);
                    const latStr = lat.toFixed(6);
                    const lngStr = lng.toFixed(6);

                    inputLocation.value = `Lat: ${latStr}, Lng: ${lngStr}`;

                    if (distance <= ALLOWED_RADIUS) {
                        isWithinRange = true;
                        gpsStatus.className = "p-3 rounded-xl border flex items-center gap-2.5 text-sm font-semibold transition duration-150 bg-emerald-50 border-emerald-100 text-emerald-800";
                        gpsStatus.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-emerald-600 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            <span class="text-xs">Lokasi terverifikasi di area asrama (jarak: ${Math.round(distance)} m)</span>
                        `;
                        if (webcamStream) {
                            btnCapture.removeAttribute('disabled');
                        }
                    } else {
                        isWithinRange = false;
                        gpsStatus.className = "p-3 rounded-xl border flex items-center gap-2.5 text-sm font-semibold transition duration-150 bg-rose-50 border-rose-100 text-rose-800";
                        gpsStatus.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-rose-600 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                            <span class="text-xs">Anda di luar area asrama (jarak: ${Math.round(distance)} m). Pelaporan hanya diperbolehkan di area PRODITA.</span>
                        `;
                        btnCapture.setAttribute('disabled', 'true');
                    }
                },
                (error) => {
                    console.error('GPS gagal:', error);
                    isWithinRange = false;
                    inputLocation.value = 'GPS Tidak Diizinkan / Mati';
                    gpsStatus.className = "p-3 rounded-xl border flex items-center gap-2.5 text-sm font-semibold transition duration-150 bg-rose-50 border-rose-100 text-rose-800";
                    gpsStatus.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-rose-600 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                        <span class="text-xs">GPS Mati / Izin Ditolak. Harap aktifkan GPS untuk lapor.</span>
                    `;
                    btnCapture.setAttribute('disabled', 'true');
                },
                { enableHighAccuracy: true, timeout: 8000 }
            );
        } else {
            isWithinRange = false;
            inputLocation.value = 'GPS Tidak Didukung Browser';
            gpsStatus.className = "p-3 rounded-xl border flex items-center gap-2.5 text-sm font-semibold transition duration-150 bg-rose-50 border-rose-100 text-rose-850";
            gpsStatus.innerHTML = `<span class="text-xs">Geolocation Tidak Didukung</span>`;
            btnCapture.setAttribute('disabled', 'true');
        }
    }

    function closeReturnModal() {
        const modal = document.getElementById('return-modal');
        const card = document.getElementById('return-modal-card');
        
        card.style.transform = 'translate(-50%, -50%) scale(0.95)';
        card.style.opacity = '0';
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.style.display = 'none';
            retakePhoto();
        }, 300);

        if (webcamStream) {
            webcamStream.getTracks().forEach(track => track.stop());
            webcamStream = null;
        }
    }

    function capturePhoto() {
        const video = document.getElementById('webcam-preview');
        const canvas = document.getElementById('photo-canvas');
        const preview = document.getElementById('captured-preview');
        const inputPhoto = document.getElementById('input-return-photo');
        const inputLocation = document.getElementById('input-return-location');
        
        const btnCapture = document.getElementById('btn-capture');
        const btnRetake = document.getElementById('btn-retake');
        const btnSubmit = document.getElementById('btn-submit');

        // Set Resolusi Canvas sesuai Resolusi Video
        canvas.width = video.videoWidth || 640;
        canvas.height = video.videoHeight || 480;

        const ctx = canvas.getContext('2d');
        
        // Mirroring selfie photo jika perlu (kamera depan biasanya mirror)
        // Di sini kita gambar langsung apa adanya agar tidak membingungkan
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Watermark overlay
        const barHeight = Math.round(canvas.height * 0.16);
        ctx.fillStyle = 'rgba(0, 0, 0, 0.6)';
        ctx.fillRect(0, canvas.height - barHeight, canvas.width, barHeight);

        // Teks Watermark
        ctx.fillStyle = '#ffffff';
        ctx.textBaseline = 'middle';

        const padding = Math.round(canvas.width * 0.03);
        const fontSizeLarge = Math.max(12, Math.round(canvas.height * 0.04));
        const fontSizeSmall = Math.max(10, Math.round(canvas.height * 0.03));

        // Line 1: Nama dan NIM
        ctx.font = `bold ${fontSizeLarge}px Arial, sans-serif`;
        const name = @js($student->user->name);
        const nim = @js($student->nim);
        ctx.fillText(`${name} (${nim})`, padding, canvas.height - barHeight + padding * 0.7);

        // Line 2: Waktu & GPS
        ctx.font = `${fontSizeSmall}px Arial, sans-serif`;
        
        // Format waktu local
        const now = new Date();
        const dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ' WIB';
        const locationStr = inputLocation.value || 'GPS Tidak Terdeteksi';

        ctx.fillText(`${dateStr}, ${timeStr} | ${locationStr}`, padding, canvas.height - padding * 0.7);

        // Konversi ke base64
        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        inputPhoto.value = dataUrl;
        
        // Update preview & switch tampilan
        preview.src = dataUrl;
        preview.classList.remove('hidden');
        video.classList.add('hidden');
        
        btnCapture.classList.add('hidden');
        btnRetake.classList.remove('hidden');
        btnSubmit.classList.remove('hidden');

        // Hentikan webcam
        if (webcamStream) {
            webcamStream.getTracks().forEach(track => track.stop());
            webcamStream = null;
        }
    }

    function retakePhoto() {
        const video = document.getElementById('webcam-preview');
        const preview = document.getElementById('captured-preview');
        const inputPhoto = document.getElementById('input-return-photo');
        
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

        // Jalankan kembali webcam
        navigator.mediaDevices.getUserMedia({ 
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false 
        })
        .then(stream => {
            webcamStream = stream;
            video.srcObject = stream;
            cameraLoading.classList.add('hidden');
            if (isWithinRange) {
                btnCapture.removeAttribute('disabled');
            }
        })
        .catch(err => {
            console.error('Kamera gagal dimuat saat retake:', err);
            cameraLoading.innerHTML = `<span class="text-rose-400 font-bold text-xs p-4">Kamera Gagal Dimuat</span>`;
        });
    }

    // Validasi sisi klien sebelum kirim: foto wajib ada dan tidak melebihi batas.
    document.getElementById('return-report-form')?.addEventListener('submit', function(e) {
        const photoInput = document.getElementById('input-return-photo');

        if (!photoInput.value) {
            e.preventDefault();
            alert('Silakan ambil foto bukti kepulangan terlebih dahulu.');
            return;
        }

        if (photoInput.value.length > MAX_PHOTO_BASE64_LENGTH) {
            e.preventDefault();
            alert('Ukuran foto terlalu besar. Silakan ambil ulang dengan resolusi lebih rendah.');
        }
    });
</script>
