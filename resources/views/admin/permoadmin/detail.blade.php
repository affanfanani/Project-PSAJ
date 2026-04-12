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

                            <h2 class="font-semibold">
                                {{ $berkas->pengajuan->nama ?? ($berkas->pengajuan->user->nama ?? '-') }}
                            </h2>
                            <p class="text-xs text-gray-500">SMKN 10 SURABAYA</p>
                        </div>

                        <div class="mt-4 text-sm text-center space-y-1">
                            <p><span class="text-gray-500">Email</span> : {{ $berkas->pengajuan->user->email ?? '-' }}</p>
                            <p><span class="text-gray-500">Status</span> : {{ ucfirst($berkas->pengajuan->status) }}</p>
                        </div>

                    </div>

                    <!-- CONTENT -->
                    <div class="flex-1">

                        <!-- STATUS -->
                        <div class="flex justify-between items-center mb-4">

                            @if (in_array($berkas->pengajuan->status, ['pending', 'diproses']))
                                <span class="bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full">
                                    DIPROSES
                                </span>
                            @elseif ($berkas->pengajuan->status == 'disetujui')
                                <span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full">
                                    DITERIMA
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 text-xs px-3 py-1 rounded-full">
                                    DITOLAK
                                </span>
                            @endif

                            <p class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($berkas->pengajuan->created_at)->translatedFormat('d F Y') }}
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
                                {{ $$berkas->pengajuan->alasan ?? 'Tidak ada keterangan' }}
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

                                    <a href="{{ asset('storage/' . $berkas->path_file) }}"
                                        class="text-blue-500 text-sm hover:underline" target="_blank">
                                        Lihat
                                    </a>

                                </div>
                            @else
                                <p class="text-gray-400 text-sm">Tidak ada dokumen</p>
                            @endif

                        </div>

                        <!-- ACTION -->
                        <div class="flex flex-wrap gap-3">

                            <div class="flex gap-2 mt-4">

                                <form action="{{ route('permoadmin.updateStatus', $berkas->pengajuan->id) }}" method="POST"
                                    class="inline-block">
                                    @method('PUT')
                                    @csrf
                                    <button type="submit"
                                        class="bg-teal-900 hover:bg-teal-800 text-white px-4 py-2 rounded-lg text-sm">Approve</button>
                                </form>

                                <form action="{{ route('permoadmin.rejectStatus', $berkas->pengajuan->id) }}" method="POST"
                                    class="inline-block ml-2">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit"
                                        class="border border-red-500 text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg text-sm">Reject</button>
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

@endsection