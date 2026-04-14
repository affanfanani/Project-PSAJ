@extends('layouts.app')

@section('title', 'Detail Permohonan')

@section('content')

    <style>
        #preview:target {
            display: flex;
        }
    </style>

    <div class="flex min-h-screen bg-gray-100">

        @include('components.sideadmin')

        <div class="flex-1 p-6 lg:ml-64">

            <!-- HEADER -->
            <h1 class="text-2xl font-semibold mb-1">
                Permintaan Permohonan Surat
            </h1>
            <p class="text-gray-500 text-sm mb-6">
                Status Permohonan Surat
            </p>

            <div class="bg-white rounded-xl shadow p-6">

                <div class="flex flex-col lg:flex-row gap-6">

                    <!-- SIDEBAR IDENTITAS -->
                    <div class="w-full lg:w-1/4 border-r pr-4">

                        <div class="flex flex-col items-center text-center">
                            <img src="{{ asset('images/profil.jpg') }}" class="w-20 h-20 rounded-lg object-cover mb-3">

                            <h2 class="font-semibold">{{ $pengajuan->nama ?? ($pengajuan->user->nama ?? '-') }}</h2>
                            <p class="text-xs text-gray-500">SMKN 10 SURABAYA</p>
                        </div>

                        <div class="mt-4 text-sm text-center space-y-1">
                            <p><span class="text-gray-500">Email</span> : {{ $pengajuan->user->email ?? '-' }}</p>
                            <p><span class="text-gray-500">Status</span> : {{ ucfirst($pengajuan->status) }}</p>
                        </div>

                    </div>

                    <!-- CONTENT -->
                    <div class="flex-1">

                        <!-- STATUS -->
                        <div class="flex justify-between items-center mb-4">

                            @if (in_array($pengajuan->status, ['pending', 'diproses']))
                                <span class="bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full">
                                    DIPROSES
                                </span>
                            @elseif ($pengajuan->status == 'disetujui')
                                <span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full">
                                    SELESAI
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs px-3 py-1 rounded-full">
                                    DITOLAK
                                </span>
                            @endif

                            <p class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <!-- JUDUL -->
                        <h2 class="text-xl font-semibold mb-4">
                            Permohonan Surat
                        </h2>

                        <!-- ALASAN -->
                        <div class="mb-4">
                            <label class="text-xs text-gray-500">ALASAN PERMOHONAN</label>
                            <div class="bg-gray-100 p-3 rounded-lg text-sm mt-1">
                                {{ $pengajuan->alasan ?? 'Tidak ada keterangan' }}
                            </div>
                        </div>

                        <!-- DOKUMEN -->
                        <div class="mb-4">

                            <h3 class="font-semibold mb-3">Dokumen</h3>

                            @if ($berkas)
                                <div class="bg-gray-100 p-4 rounded-lg flex justify-between items-center">

                                    <div>
                                        <p class="font-medium text-sm">
                                            {{ basename($berkas->nama_file) }}
                                        </p>
                                        <p class="text-xs text-gray-500">File Upload</p>
                                    </div>

                                    <a href="{{ asset('storage/berkas/' . $berkas->nama_file) }}" target="_blank"
                                        class="text-blue-500 text-sm hover:underline">
                                        Lihat
                                    </a>

                                </div>
                            @else
                                <p class="text-gray-400 text-sm">Tidak ada dokumen</p>
                            @endif

                        </div>

                        <!-- Catatan Admin -->
                        <div class="mb-4">
                            <label class="text-xs text-gray-500">Catatan Admin</label>
                            <textarea id="catatan_admin_textarea" class="w-full mt-1 px-3 py-2 border rounded-lg text-sm">{{ $pengajuan->catatan_admin }}</textarea>
                        </div>

                        <!-- ACTION -->
                        <div class="flex flex-wrap gap-3">

                            <div class="flex gap-2 mt-4">

                                <form id="approveForm" action="{{ route('permoadmin.updateStatus', $pengajuan->id) }}"
                                    method="POST" class="inline-block">
                                    @method('PUT')
                                    @csrf
                                    <input id="catatan_admin_input_approve" type="hidden" name="catatan_admin"
                                        value="">
                                    <button type="submit"
                                        class="bg-teal-900 hover:bg-teal-800 text-white px-4 py-2 rounded-lg text-sm">Terima</button>
                                </form>

                                <form id="rejectForm" action="{{ route('permoadmin.rejectStatus', $pengajuan->id) }}"
                                    method="POST" class="inline-block ml-2">
                                    @method('PUT')
                                    @csrf
                                    <input id="catatan_admin_input_reject" type="hidden" name="catatan_admin"
                                        value="">
                                    <button type="submit"
                                        class="border border-red-500 text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg text-sm">Tolak</button>
                                </form>
                            </div>
                        </div>

                        <!-- BACK -->
                        <div class="flex justify-end mt-6">
                            <a href="/admin/permoadmin" class="px-5 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300">
                                Kembali
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- PREVIEW FILE -->
    @if ($pengajuan->file_permohonan)
        <div id="preview" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
            <div class="bg-white p-4 rounded-lg relative max-w-lg w-full">

                {{-- kalau gambar --}}
                <img src="{{ asset('storage/' . $pengajuan->file_permohonan) }}" class="w-full rounded-lg">

                {{-- tombol close --}}
                <a href="#" class="absolute top-2 right-2 bg-white px-3 py-1 rounded shadow text-sm">✕</a>

                {{-- download --}}
                <a href="{{ asset('storage/' . $pengajuan->file_permohonan) }}" target="_blank"
                    class="block mt-3 text-center text-blue-500 underline text-sm">
                    Download File
                </a>

            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var textarea = document.getElementById('catatan_admin_textarea');
            var approveForm = document.getElementById('approveForm');
            var rejectForm = document.getElementById('rejectForm');
            var hiddenApprove = document.getElementById('catatan_admin_input_approve');
            var hiddenReject = document.getElementById('catatan_admin_input_reject');

            if (approveForm && textarea && hiddenApprove) {
                approveForm.addEventListener('submit', function() {
                    hiddenApprove.value = textarea.value || '';
                });
            }

            if (rejectForm && textarea && hiddenReject) {
                rejectForm.addEventListener('submit', function() {
                    hiddenReject.value = textarea.value || '';
                });
            }
        });
    </script>

@endsection