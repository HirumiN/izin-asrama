<script>
    const DEFAULT_PESIAR_RETURN_TIME = @js($defaultPesiarReturnTime);

    // Tab switcher untuk Pengajuan Pending
    function switchPendingTab(type) {
        const tabPesiar = document.getElementById('tab-pending-pesiar');
        const tabBermalam = document.getElementById('tab-pending-bermalam');
        const containerPesiar = document.getElementById('container-pending-pesiar');
        const containerBermalam = document.getElementById('container-pending-bermalam');

        if (type === 'pesiar') {
            tabPesiar.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
            tabPesiar.classList.remove('text-slate-500');
            tabBermalam.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
            tabBermalam.classList.add('text-slate-500');

            containerPesiar.classList.remove('hidden');
            containerBermalam.classList.add('hidden');
        } else {
            tabBermalam.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
            tabBermalam.classList.remove('text-slate-500');
            tabPesiar.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
            tabPesiar.classList.add('text-slate-500');

            containerBermalam.classList.remove('hidden');
            containerPesiar.classList.add('hidden');
        }
    }

    // Tab switcher untuk Mahasiswa Sedang Keluar (Izin Aktif)
    function switchActiveTab(type) {
        const tabPesiar = document.getElementById('tab-active-pesiar');
        const tabBermalam = document.getElementById('tab-active-bermalam');
        const containerPesiar = document.getElementById('container-active-pesiar');
        const containerBermalam = document.getElementById('container-active-bermalam');

        if (type === 'pesiar') {
            tabPesiar.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
            tabPesiar.classList.remove('text-slate-500');
            tabBermalam.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
            tabBermalam.classList.add('text-slate-500');

            containerPesiar.classList.remove('hidden');
            containerBermalam.classList.add('hidden');
        } else {
            tabBermalam.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
            tabBermalam.classList.remove('text-slate-500');
            tabPesiar.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
            tabPesiar.classList.add('text-slate-500');

            containerBermalam.classList.remove('hidden');
            containerPesiar.classList.add('hidden');
        }
    }

    // Synchronize global Pesiar return time setting with bulk form and approval modal
    function syncPesiarReturnTime(val) {
        if (!val) return;
        localStorage.setItem('pesiar_return_time', val);

        const bulkInput = document.getElementById('bulk-pesiar-return-time');
        if (bulkInput) bulkInput.value = val;

        const bulkDisplay = document.getElementById('bulk-display-return-time');
        if (bulkDisplay) bulkDisplay.textContent = val + ' WIB';

        const modalInput = document.getElementById('custom_return_time');
        if (modalInput) modalInput.value = val;
    }

    // Handler untuk checkbox massal / bulk action & inisialisasi pengaturan jam pesiar
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi batas waktu pesiar dari localStorage atau default config
        const savedTime = localStorage.getItem('pesiar_return_time') || DEFAULT_PESIAR_RETURN_TIME;
        const globalInput = document.getElementById('global-pesiar-return-time');
        if (globalInput) {
            globalInput.value = savedTime;
        }
        syncPesiarReturnTime(savedTime);

        // Setup bulk action untuk Pesiar Pending
        setupBulkHandlers('pesiar');
        
        // Setup bulk action untuk Bermalam Pending
        setupBulkHandlers('bermalam');

        // Auto-switch tabs based on pagination params in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('pending_bermalam_page')) {
            switchPendingTab('bermalam');
        }
        if (urlParams.has('active_bermalam_page')) {
            switchActiveTab('bermalam');
        }
    });

    // Re-run setup handlers when container content updates via AJAX
    document.addEventListener('container-loaded', function(e) {
        const containerId = e.detail.containerId;
        if (containerId === 'container-pending-pesiar') {
            setupBulkHandlers('pesiar');
            const savedTime = localStorage.getItem('pesiar_return_time') || DEFAULT_PESIAR_RETURN_TIME;
            const globalInput = document.getElementById('global-pesiar-return-time');
            if (globalInput) globalInput.value = savedTime;
            syncPesiarReturnTime(savedTime);
        } else if (containerId === 'container-pending-bermalam') {
            setupBulkHandlers('bermalam');
        }
    });

    function setupBulkHandlers(type) {
        const selectAll = document.getElementById(`select-all-pending-${type}`);
        const checkboxes = document.querySelectorAll(`.pending-checkbox-${type}`);
        const bulkControls = document.getElementById(`bulk-controls-${type}`);
        const countText = document.getElementById(`bulk-selected-count-${type}`);

        if (!selectAll) return;

        function updateControls() {
            const checkedCount = document.querySelectorAll(`.pending-checkbox-${type}:checked`).length;
            if (checkedCount > 0) {
                bulkControls.classList.remove('hidden');
                countText.textContent = checkedCount + ' pengajuan terpilih';
            } else {
                bulkControls.classList.add('hidden');
            }
        }

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            updateControls();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                updateControls();
                const allChecked = Array.from(checkboxes).every(c => c.checked);
                selectAll.checked = allChecked;
            });
        });
    }

    function submitBulk(type, actionType) {
        const actionInput = document.getElementById(`bulk-action-type-${type}`);
        const form = document.getElementById(`bulk-form-pending-${type}`);
        actionInput.value = actionType;

        if (type === 'pesiar' && actionType === 'approve') {
            const globalTime = document.getElementById('global-pesiar-return-time')?.value || localStorage.getItem('pesiar_return_time') || DEFAULT_PESIAR_RETURN_TIME;
            syncPesiarReturnTime(globalTime);
        }

        form.submit();
    }

    function confirmBulkDelete(type) {
        const checkedCount = document.querySelectorAll(`.pending-checkbox-${type}:checked`).length;
        if (checkedCount === 0) return;

        if (confirm(`⚠️ PERINGATAN HAPUS MASAL:\nApakah Anda yakin ingin menghapus ${checkedCount} pengajuan izin terpilih secara permanen?\nData izin yang dihapus tidak dapat dikembalikan!`)) {
            submitBulk(type, 'delete');
        }
    }

    function singleAction(actionType, id, permitType = 'pesiar') {
        const modal = document.getElementById('action-modal');
        const card = document.getElementById('action-modal-card');
        const title = document.getElementById('action-modal-title');
        const desc = document.getElementById('action-modal-desc');
        const form = document.getElementById('action-modal-form');
        const noteLabel = document.getElementById('action-note-label');
        const noteInput = document.getElementById('admin_note');
        const btnSubmit = document.getElementById('action-btn-submit');
        const wrapperCustomTime = document.getElementById('wrapper-custom-return-time');
        const wrapperCustomDate = document.getElementById('wrapper-custom-return-date');
        const customTimeInput = document.getElementById('custom_return_time');
        const customDateInput = document.getElementById('custom_return_date');

        // Set action url
        form.action = actionType === 'approve' 
            ? `/admin/permits/${id}/approve` 
            : `/admin/permits/${id}/reject`;

        noteInput.value = '';

        if (actionType === 'approve') {
            title.innerText = 'Setujui Pengajuan Izin';
            desc.innerText = 'Apakah Anda yakin ingin menyetujui pengajuan izin ini? Anda bisa menambahkan catatan opsional untuk mahasiswa di bawah ini.';
            noteLabel.innerText = 'Catatan Persetujuan (Opsional)';
            noteInput.placeholder = 'Contoh: Silakan keluar, hati-hati di jalan.';
            noteInput.required = false;

            if (permitType === 'pesiar') {
                wrapperCustomTime.classList.remove('hidden');
                wrapperCustomDate.classList.add('hidden');
                customDateInput.disabled = true;
                customDateInput.value = '';
                customTimeInput.disabled = false;

                const activeTime = document.getElementById('global-pesiar-return-time')?.value || localStorage.getItem('pesiar_return_time') || DEFAULT_PESIAR_RETURN_TIME;
                customTimeInput.value = activeTime;
            } else {
                wrapperCustomTime.classList.add('hidden');
                wrapperCustomDate.classList.remove('hidden');
                customTimeInput.disabled = true;
                customTimeInput.value = '';
                customDateInput.disabled = false;
                customDateInput.value = '';
            }

            btnSubmit.innerText = 'Setujui / ACC';
            btnSubmit.className = 'flex-1 py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md transition duration-150 transform active:scale-[0.98] flex items-center justify-center';
        } else {
            wrapperCustomTime.classList.add('hidden');
            wrapperCustomDate.classList.add('hidden');
            customTimeInput.disabled = true;
            customDateInput.disabled = true;
            title.innerText = 'Tolak Pengajuan Izin';
            desc.innerText = 'Apakah Anda yakin ingin menolak pengajuan izin ini? Harap tuliskan alasan penolakan agar mahasiswa mengetahuinya.';
            noteLabel.innerText = 'Alasan Penolakan';
            noteInput.placeholder = 'Contoh: Alasan tidak mendesak, atau kuota keluar penuh.';
            noteInput.required = true;

            btnSubmit.innerText = 'Tolak Izin';
            btnSubmit.className = 'flex-1 py-3 px-4 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-sm font-bold shadow-md transition duration-150 transform active:scale-[0.98] flex items-center justify-center';
        }

        // Move to body
        document.body.appendChild(modal);

        modal.classList.remove('hidden');
        modal.style.display = 'block';

        setTimeout(() => {
            card.style.transform = 'translate(-50%, -50%) scale(1)';
            card.style.opacity = '1';
        }, 10);
    }

    function closeActionModal() {
        const modal = document.getElementById('action-modal');
        const card = document.getElementById('action-modal-card');

        card.style.transform = 'translate(-50%, -50%) scale(0.95)';
        card.style.opacity = '0';

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }, 300);
    }

    function openEvidenceModal(photoUrl, location, name, nim) {
        const modal = document.getElementById('evidence-modal');
        const card = document.getElementById('evidence-modal-card');
        const title = document.getElementById('evidence-modal-title');
        const img = document.getElementById('evidence-img');
        const locText = document.getElementById('evidence-location');

        title.innerText = `Bukti Pulang: ${name} (${nim})`;
        img.src = photoUrl;
        locText.innerText = location || 'GPS Tidak Terdeteksi';

        // Pindahkan modal ke body agar di atas semua elemen (sidebar, navbar, dll)
        document.body.appendChild(modal);

        // Tampilkan modal
        modal.classList.remove('hidden');
        modal.style.display = 'block';

        // Animasi masuk
        setTimeout(() => {
            card.style.transform = 'translate(-50%, -50%) scale(1)';
            card.style.opacity = '1';
        }, 10);
    }

    function closeEvidenceModal() {
        const modal = document.getElementById('evidence-modal');
        const card = document.getElementById('evidence-modal-card');

        // Animasi keluar
        card.style.transform = 'translate(-50%, -50%) scale(0.95)';
        card.style.opacity = '0';

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }, 300);
    }

    // Close modal on backdrop click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('evidence-modal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeEvidenceModal();
                }
            });
        }

        const actionModal = document.getElementById('action-modal');
        if (actionModal) {
            actionModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeActionModal();
                }
            });
        }
    });

    // Close modal on ESC key press
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('evidence-modal');
            if (modal && !modal.classList.contains('hidden')) {
                closeEvidenceModal();
            }

            const actionModal = document.getElementById('action-modal');
            if (actionModal && !actionModal.classList.contains('hidden')) {
                closeActionModal();
            }
        }
    });
</script>
