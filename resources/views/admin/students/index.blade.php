@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')
@section('page_title', 'Daftar Mahasiswa Asrama')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Semua Data Mahasiswa</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola akun dan informasi asrama bagi seluruh mahasiswa terdaftar.</p>
        </div>
        <div class="shrink-0 flex items-center gap-2">
            <a href="{{ route('admin.students.export-csv', request()->query()) }}" download id="export-csv-btn" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export CSV
            </a>
            <a href="{{ route('admin.students.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition duration-150 transform active:scale-[0.98]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Mahasiswa
            </a>
        </div>
    </div>

    <!-- Search & Filters Card -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm">
        
        <!-- Pencarian Realtime -->
        <div class="p-4 border-b border-slate-100">
            <div class="relative flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.608 10.608Z" />
                </svg>
                <input type="text" id="student-search-input" value="{{ request('search') }}"
                    class="w-full pl-12 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition duration-200"
                    placeholder="Ketik nama atau NIM untuk mencari..." autocomplete="off">
                <button type="button" id="search-clear-btn" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition {{ request('search') ? '' : 'hidden' }}" title="Hapus pencarian">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Filter Dropdowns -->
        <div class="p-4 bg-slate-50/50 flex flex-col sm:flex-row items-end gap-3">
            <!-- Urut -->
            <div class="w-full sm:flex-1">
                <label for="filter-sort" class="block text-[11px] font-bold uppercase text-slate-500 mb-1.5 tracking-wider">Urut Berdasarkan</label>
                <select id="filter-sort" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 cursor-pointer">
                    <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru Terdaftar</option>
                    <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama Terdaftar</option>
                    <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>Nama A → Z</option>
                    <option value="za" {{ request('sort') === 'za' ? 'selected' : '' }}>Nama Z → A</option>
                </select>
            </div>

            <!-- Status Akun -->
            <div class="w-full sm:flex-1">
                <label for="filter-status" class="block text-[11px] font-bold uppercase text-slate-500 mb-1.5 tracking-wider">Status Akun</label>
                <select id="filter-status" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 cursor-pointer">
                    <option value="" {{ !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="ditangguhkan" {{ request('status') === 'ditangguhkan' ? 'selected' : '' }}>Diblokir</option>
                </select>
            </div>

            <!-- Terdaftar Sejak -->
            <div class="w-full sm:flex-1">
                <label for="filter-date" class="block text-[11px] font-bold uppercase text-slate-500 mb-1.5 tracking-wider">Terdaftar Sejak</label>
                <input type="date" id="filter-date" value="{{ request('registered_since') }}"
                    class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-lg text-sm text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 cursor-pointer">
            </div>

            <!-- Reset Filters -->
            <div class="w-full sm:w-auto shrink-0">
                <label class="block text-[11px] font-bold uppercase text-transparent mb-1.5 tracking-wider sm:block hidden">&nbsp;</label>
                <button type="button" id="reset-filters-btn" class="w-full sm:w-auto px-4 py-2.5 bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg text-sm font-semibold transition duration-150 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" />
                    </svg>
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Student List Card -->
    <div class="p-6 glass-card border-slate-200/80 space-y-6" id="container-students">
        @if($students->isEmpty())
            <div class="text-center py-12 text-slate-400 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 mx-auto mb-3 text-slate-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 16.318A4.486 4.486 0 0 0 12.016 15a4.486 4.486 0 0 0-3.198 1.318M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                </svg>
                Tidak ada data mahasiswa ditemukan.
            </div>
        @else
            <!-- Bulk Action Toolbar -->
            <form action="{{ route('admin.students.bulk-delete') }}" method="POST" id="form-bulk-delete-students">
                @csrf
                <div id="student-bulk-bar" class="hidden mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-center justify-between shadow-sm animate-fade-in">
                    <div class="flex items-center gap-3">
                        <span class="p-1.5 bg-rose-100 text-rose-700 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </span>
                        <div>
                            <span class="text-sm font-bold text-rose-900" id="student-selected-count">0 mahasiswa terpilih</span>
                            <p class="text-xs text-rose-700">Pilih opsi di bawah untuk menghapus seluruh akun & riwayat mahasiswa terpilih.</p>
                        </div>
                    </div>
                    <button type="button" onclick="showBulkDeleteStudentsModal()" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow transition flex items-center gap-1.5 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Hapus Terpilih
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-650">
                        <thead class="text-xs uppercase bg-slate-50 text-slate-500 border-b border-slate-200 font-bold">
                            <tr>
                                <th class="px-4 py-3.5 text-center w-10">
                                    <input type="checkbox" id="select-all-students" onclick="toggleSelectAllStudents(this)" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                                </th>
                                <th class="px-6 py-3.5">Mahasiswa</th>
                                <th class="px-6 py-3.5">NIM</th>
                                <th class="px-6 py-3.5">Kamar</th>
                                <th class="px-6 py-3.5">No. Telepon</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Terdaftar Sejak</th>
                                <th class="px-6 py-3.5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80 font-medium">
                            @foreach($students as $student)
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="px-4 py-4 text-center">
                                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" onchange="updateStudentBulkBar()" class="student-checkbox w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                                    </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $student->user->name }}</div>
                                    <div class="text-xs text-slate-500 font-medium">{{ $student->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-800 font-semibold">
                                    {{ $student->nim }}
                                </td>
                                <td class="px-6 py-4 text-slate-800">
                                    <span class="px-2 py-1 bg-blue-50 border border-blue-100 text-blue-700 text-xs font-bold rounded-lg">
                                        {{ $student->dorm_room }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-800">
                                    {{ $student->phone ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($student->isSuspended())
                                        <span class="px-2 py-1 bg-rose-50 border border-rose-100 text-rose-700 text-[11px] font-bold uppercase rounded-md">
                                            Diblokir
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-emerald-50 border border-emerald-100 text-emerald-700 text-[11px] font-bold uppercase rounded-md">
                                            Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-500 text-xs">
                                    {{ $student->created_at->format('d/m/Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.students.edit', $student) }}"
                                            class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 border border-blue-700 text-white rounded-lg text-xs font-bold transition duration-150 cursor-pointer shadow-sm flex items-center gap-1.5"
                                            style="background-color:#2563eb;border-color:#1d4ed8;color:#fff;"
                                            title="Edit biodata mahasiswa">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.students.resetPassword', $student) }}" method="POST" id="form-reset-{{ $student->id }}">
                                            @csrf
                                            <button type="button" 
                                                onclick="showResetPasswordModal({{ Js::from($student->user->name) }}, {{ Js::from($student->nim) }}, 'form-reset-{{ $student->id }}')"
                                                class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 border border-amber-600 text-white rounded-lg text-xs font-bold transition duration-150 cursor-pointer shadow-sm flex items-center gap-1.5" 
                                                style="background-color:#f59e0b;border-color:#d97706;color:#fff;"
                                                title="Reset Password ke NIM">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25z" />
                                                </svg>
                                                Reset
                                            </button>
                                        </form>

                                        @if($student->isSuspended())
                                            <form action="{{ route('admin.students.liftSuspension', $student) }}" method="POST" id="form-lift-{{ $student->id }}" data-student-action="lift">
                                                @csrf
                                                <button type="button" 
                                                    onclick="showLiftSuspensionModal({{ Js::from($student->user->name) }}, 'form-lift-{{ $student->id }}')"
                                                    class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 border border-emerald-700 text-white rounded-lg text-xs font-bold transition duration-150 cursor-pointer shadow-sm flex items-center gap-1.5"
                                                    style="background-color:#059669;border-color:#047857;color:#fff;"
                                                    title="Cabut penangguhan akun">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                    </svg>
                                                    Buka
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.students.suspend', $student) }}" method="POST" id="form-suspend-{{ $student->id }}" data-student-action="suspend">
                                                @csrf
                                                <button type="button" 
                                                    onclick="showSuspendModal({{ Js::from($student->user->name) }}, 'form-suspend-{{ $student->id }}')"
                                                    class="px-3 py-1.5 bg-orange-500 hover:bg-orange-600 border border-orange-600 text-white rounded-lg text-xs font-bold transition duration-150 cursor-pointer shadow-sm flex items-center gap-1.5"
                                                    style="background-color:#f97316;border-color:#ea580c;color:#fff;"
                                                    title="Tangguhkan / blokir akun mahasiswa">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                                                    </svg>
                                                    Blokir
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST" id="form-delete-{{ $student->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                onclick="showDeleteStudentModal({{ Js::from($student->user->name) }}, {{ Js::from($student->nim) }}, 'form-delete-{{ $student->id }}')"
                                                class="p-2 bg-red-600 hover:bg-red-700 border border-red-700 text-white rounded-lg transition duration-150 cursor-pointer shadow-sm flex items-center justify-center" 
                                                style="background-color:#dc2626;border-color:#b91c1c;color:#fff;"
                                                title="Hapus Mahasiswa">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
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
                {{ $students->links() }}
            </div>
        @endif
    </div>

    <!-- Custom Action Confirmation Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm hidden transition-opacity duration-200 opacity-0">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 max-w-md w-full p-6 space-y-5 transform transition-all duration-200 scale-95" id="confirm-modal-box">
            <!-- Header & Icon -->
            <div class="flex items-start gap-4">
                <div id="confirm-modal-icon-bg" class="p-3 bg-amber-50 border border-amber-100 rounded-xl text-amber-600 shrink-0">
                    <svg id="confirm-modal-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 id="confirm-modal-title" class="text-lg font-bold text-slate-900">Konfirmasi Reset Password</h3>
                    <p id="confirm-modal-message" class="text-sm text-slate-500 leading-relaxed">
                        Apakah Anda yakin ingin mereset password untuk mahasiswa ini?
                    </p>
                </div>
            </div>

            <!-- Details Badge / Card -->
            <div id="confirm-modal-detail" class="px-4 py-3 bg-slate-50 border border-slate-200/70 rounded-xl text-xs space-y-1.5">
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeActionModal()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition duration-150 cursor-pointer">
                    Batal
                </button>
                <button type="button" id="confirm-modal-submit-btn" onclick="submitActionModalForm()" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm rounded-xl shadow-md transition duration-150 cursor-pointer">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
let targetFormId = null;

function showResetPasswordModal(name, nim, formId) {
    targetFormId = formId;
    
    document.getElementById('confirm-modal-title').textContent = 'Reset Password Mahasiswa';
    document.getElementById('confirm-modal-message').textContent = 'Password akun akan disamakan dengan NIM mahasiswa.';
    
    const detailBox = document.getElementById('confirm-modal-detail');
    detailBox.innerHTML = `
        <div class="text-slate-600 font-medium">Mahasiswa: <strong class="text-slate-900 font-bold">${name}</strong></div>
        <div class="text-slate-600 font-medium">Password Baru: <code class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-mono font-bold text-xs">${nim}</code></div>
    `;

    const iconBg = document.getElementById('confirm-modal-icon-bg');
    iconBg.className = 'p-3 bg-amber-50 border border-amber-100 rounded-xl text-amber-600 shrink-0';
    iconBg.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25z" /></svg>`;

    const btn = document.getElementById('confirm-modal-submit-btn');
    btn.className = 'px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm rounded-xl shadow-md transition duration-150 cursor-pointer';
    btn.textContent = 'Ya, Reset Password';

    openActionModal();
}

function showLiftSuspensionModal(name, formId) {
    targetFormId = formId;

    document.getElementById('confirm-modal-title').textContent = 'Cabut Penangguhan';
    document.getElementById('confirm-modal-message').textContent = 'Apakah Anda yakin ingin mencabut penangguhan mahasiswa ini?';

    const detailBox = document.getElementById('confirm-modal-detail');
    detailBox.innerHTML = `<div class="text-slate-600 font-medium">Mahasiswa: <strong class="text-slate-900 font-bold">${name}</strong></div>`;

    const iconBg = document.getElementById('confirm-modal-icon-bg');
    iconBg.className = 'p-3 bg-emerald-50 border border-emerald-100 rounded-xl text-emerald-600 shrink-0';
    iconBg.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>`;

    const btn = document.getElementById('confirm-modal-submit-btn');
    btn.className = 'px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md transition duration-150 cursor-pointer';
    btn.textContent = 'Ya, Cabut Penangguhan';

    openActionModal();
}

function showSuspendModal(name, formId) {
    targetFormId = formId;

    document.getElementById('confirm-modal-title').textContent = 'Tangguhkan Akun';
    document.getElementById('confirm-modal-message').textContent = 'Apakah Anda yakin ingin menangguhkan akun mahasiswa ini?';

    const detailBox = document.getElementById('confirm-modal-detail');
    detailBox.innerHTML = `
        <div class="text-slate-600 font-medium">Mahasiswa: <strong class="text-slate-900 font-bold">${name}</strong></div>
        <div class="text-amber-600 font-semibold mt-1">⚠️ Selama ditangguhkan, mahasiswa tidak dapat mengajukan izin keluar asrama.</div>
    `;

    const iconBg = document.getElementById('confirm-modal-icon-bg');
    iconBg.className = 'p-3 bg-orange-50 border border-orange-100 rounded-xl text-orange-600 shrink-0';
    iconBg.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>`;

    const btn = document.getElementById('confirm-modal-submit-btn');
    btn.className = 'px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm rounded-xl shadow-md transition duration-150 cursor-pointer';
    btn.textContent = 'Ya, Tangguhkan';

    openActionModal();
}

function showDeleteStudentModal(name, nim, formId) {
    targetFormId = formId;

    document.getElementById('confirm-modal-title').textContent = 'Hapus Mahasiswa';
    document.getElementById('confirm-modal-message').textContent = 'Apakah Anda yakin ingin menghapus mahasiswa ini secara permanen?';

    const detailBox = document.getElementById('confirm-modal-detail');
    detailBox.innerHTML = `
        <div class="text-slate-600 font-medium">Mahasiswa: <strong class="text-slate-900 font-bold">${name}</strong> (NIM: ${nim})</div>
        <div class="text-rose-600 font-semibold mt-1">⚠️ Perhatian: Seluruh riwayat absensi shalat, absensi kegiatan, dan izin keluar asrama mahasiswa ini akan dihapus secara permanen dari sistem dan tidak dapat dikembalikan!</div>
    `;

    const iconBg = document.getElementById('confirm-modal-icon-bg');
    iconBg.className = 'p-3 bg-rose-50 border border-rose-100 rounded-xl text-rose-600 shrink-0';
    iconBg.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>`;

    const btn = document.getElementById('confirm-modal-submit-btn');
    btn.className = 'px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-xl shadow-md transition duration-150 cursor-pointer';
    btn.textContent = 'Ya, Hapus Permanen';

    openActionModal();
}

function toggleSelectAllStudents(master) {
    const checkboxes = document.querySelectorAll('.student-checkbox');
    checkboxes.forEach(cb => cb.checked = master.checked);
    updateStudentBulkBar();
}

function updateStudentBulkBar() {
    const checked = document.querySelectorAll('.student-checkbox:checked');
    const bulkBar = document.getElementById('student-bulk-bar');
    const countSpan = document.getElementById('student-selected-count');
    const master = document.getElementById('select-all-students');

    if (checked.length > 0) {
        bulkBar.classList.remove('hidden');
        countSpan.textContent = `${checked.length} mahasiswa terpilih`;
    } else {
        bulkBar.classList.add('hidden');
    }

    const allCheckboxes = document.querySelectorAll('.student-checkbox');
    if (master && allCheckboxes.length > 0) {
        master.checked = checked.length === allCheckboxes.length;
    }
}

function showBulkDeleteStudentsModal() {
    const checkedCount = document.querySelectorAll('.student-checkbox:checked').length;
    if (checkedCount === 0) return;

    targetFormId = 'form-bulk-delete-students';

    document.getElementById('confirm-modal-title').textContent = 'Peringatan Hapus Masal Mahasiswa';
    document.getElementById('confirm-modal-message').textContent = 'Tindakan ini tidak dapat dibatalkan!';

    const detailBox = document.getElementById('confirm-modal-detail');
    detailBox.innerHTML = `
        <div class="p-3 bg-rose-50 border border-rose-200 rounded-lg text-rose-800 text-xs font-medium space-y-1">
            <div class="font-bold text-rose-900 flex items-center gap-1">
                <span>⚠️ PERINGATAN HAPUS DATA MASAL (${checkedCount} Mahasiswa)</span>
            </div>
            <p>Penghapusan ini akan menghapus akun login pengguna beserta seluruh riwayat relasinya secara permanen:</p>
            <ul class="list-disc list-inside text-[11px] font-semibold text-rose-700 space-y-0.5 mt-1">
                <li>Akun Login Mahasiswa</li>
                <li>Riwayat Permohonan Izin Keluar & Bermalam</li>
                <li>Catatan Presensi Shalat 5 Waktu</li>
                <li>Catatan Presensi Kegiatan Asrama</li>
            </ul>
        </div>
    `;

    const iconBg = document.getElementById('confirm-modal-icon-bg');
    iconBg.className = 'p-3 bg-rose-100 border border-rose-200 rounded-xl text-rose-600 shrink-0';
    iconBg.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>`;

    const btn = document.getElementById('confirm-modal-submit-btn');
    btn.className = 'px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-xl shadow-md transition duration-150 cursor-pointer';
    btn.textContent = `Ya, Hapus ${checkedCount} Mahasiswa`;

    openActionModal();
}

function openActionModal() {
    const modal = document.getElementById('confirm-modal');
    const box = document.getElementById('confirm-modal-box');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        modal.classList.remove('opacity-0');
        box.classList.remove('scale-95');
        box.classList.add('scale-100');
    });
}

function closeActionModal() {
    const modal = document.getElementById('confirm-modal');
    const box = document.getElementById('confirm-modal-box');
    modal.classList.add('opacity-0');
    box.classList.remove('scale-100');
    box.classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 200);
}

function submitActionModalForm() {
    if (!targetFormId) return;
    const form = document.getElementById(targetFormId);
    if (!form) return;

    // Aksi berbasis AJAX: jangan navigasi, cukup fetch lalu refresh daftar di tempat
    if (form.dataset.studentAction === 'lift' || form.dataset.studentAction === 'suspend') {
        submitStudentAjaxAction(form);
        return;
    }

    form.submit();
}

function submitStudentAjaxAction(form) {
    closeActionModal();

    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
    .then(async response => {
        const data = await response.json().catch(() => null);
        if (!response.ok) throw new Error(data?.error || 'Gagal mencabut penangguhan.');
        return data;
    })
    .then(data => {
        refreshStudentsList(() => showAjaxAlert(data.success));
    })
    .catch(err => {
        refreshStudentsList(() => showAjaxAlert(err.message, 'error'));
    });
}

function showAjaxAlert(message, type = 'success') {
    const container = document.getElementById('container-students');
    if (!container || !message) return;

    const existing = document.getElementById('ajax-flash-alert');
    if (existing) existing.remove();

    const div = document.createElement('div');
    div.id = 'ajax-flash-alert';
    div.className = 'mb-4 flex items-center gap-3 p-4 rounded-xl transition duration-300 ' +
        (type === 'success'
            ? 'text-emerald-800 bg-emerald-50 border border-emerald-200'
            : 'text-rose-800 bg-rose-50 border border-rose-200');

    const icon = type === 'success'
        ? '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 shrink-0 text-emerald-500"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>'
        : '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 shrink-0 text-rose-500"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>';

    div.innerHTML = icon + '<span class="text-sm font-semibold">' + message + '</span>';
    container.prepend(div);

    setTimeout(() => {
        div.style.opacity = '0';
        div.style.transition = 'opacity 0.5s ease';
        setTimeout(() => div.remove(), 500);
    }, 5000);
}

// Esc key to close modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeActionModal();
});

(function() {
    const searchInput = document.getElementById('student-search-input');
    const clearBtn = document.getElementById('search-clear-btn');
    const sortSelect = document.getElementById('filter-sort');
    const statusSelect = document.getElementById('filter-status');
    const dateInput = document.getElementById('filter-date');
    const resetBtn = document.getElementById('reset-filters-btn');
    const container = document.getElementById('container-students');

    let debounceTimer = null;

    function buildUrl() {
        const params = new URLSearchParams();
        const search = searchInput.value.trim();
        const sort = sortSelect.value;
        const status = statusSelect.value;
        const date = dateInput.value;

        if (search) params.set('search', search);
        if (sort && sort !== 'terbaru') params.set('sort', sort);
        if (status) params.set('status', status);
        if (date) params.set('registered_since', date);

        const base = "{{ route('admin.students.index') }}";
        const qs = params.toString();
        return qs ? base + '?' + qs : base;
    }

    function fetchResults(onDone) {
        const url = buildUrl();

        container.style.opacity = '0.5';
        container.style.transition = 'opacity 0.15s ease';

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContainer = doc.getElementById('container-students');

                if (newContainer) {
                    container.innerHTML = newContainer.innerHTML;
                }

                container.style.opacity = '1';
                window.history.replaceState({}, '', url);

                const exportBtn = document.getElementById('export-csv-btn');
                if (exportBtn) {
                    const exportBase = "{{ route('admin.students.export-csv') }}";
                    const params = new URLSearchParams(window.location.search);
                    exportBtn.href = params.toString() ? exportBase + '?' + params.toString() : exportBase;
                }

                if (typeof onDone === 'function') onDone();
            })
            .catch(err => {
                console.error('AJAX fetch failed:', err);
                container.style.opacity = '1';
                window.location.href = url;
            });
    }

    // Ekspor agar bisa dipanggil oleh aksi AJAX lain (mis. cabut penangguhan)
    window.refreshStudentsList = fetchResults;

    // Realtime search dengan debounce
    searchInput.addEventListener('input', function() {
        clearBtn.classList.toggle('hidden', !this.value);
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchResults, 300);
    });

    // Clear search
    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        clearBtn.classList.add('hidden');
        fetchResults();
        searchInput.focus();
    });

    // Filter dropdowns: langsung fetch saat berubah
    sortSelect.addEventListener('change', fetchResults);
    statusSelect.addEventListener('change', fetchResults);
    dateInput.addEventListener('change', fetchResults);

    // Reset semua filter
    resetBtn.addEventListener('click', function() {
        searchInput.value = '';
        sortSelect.value = 'terbaru';
        statusSelect.value = '';
        dateInput.value = '';
        clearBtn.classList.add('hidden');
        fetchResults();
    });
})();
</script>
@endpush

@endsection
