@extends('layouts.app')

@section('title', 'Detail Permohonan')

@section('content')

    <div class="flex min-h-screen bg-gray-100">

        @include('components.sidebar')

        <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64">
            <h2 class="text-3xl mb-3 font-semibold ">Detail Lengkap</h2>
            <p class="text-sm mb-6">Informasi Status Dokumen anda ada disini</p>



            <div class="max-w-5xl mx-auto space-y-6">

                <div class="bg-white p-6 rounded-xl shadow-sm border">

                    <h3 class="font-semibold text-lg mb-1">
                        {{ request('jenis_surat') == 'legalisir_ijazah' ? 'Ijazah Legalisir' : 'Surat Keterangan Lulus' }}
                    </h3>

                    <p class="text-xs text-gray-400 mb-4">
                        Diajukan pada {{ now()->format('d M Y, H:i') }} WIB
                    </p>

                    @php
                        $status = optional($berkas->pengajuan)->status ?? '';
                        // Always show Terkirim and Proses as active
                        $terkirimIcon = 'bg-green-600 text-white';
                        $terkirimText = 'text-green-600';
                        $prosesIcon = 'bg-blue-500 text-white';
                        $prosesText = 'text-blue-500';
                        $selesaiIcon =
                            $status == 'disetujui' || $status == 'ditolak'
                            ? 'bg-green-600 text-white'
                            : 'bg-gray-300 text-white';
                        $selesaiText =
                            $status == 'disetujui' || $status == 'ditolak'
                            ? 'text-green-600 font-medium'
                            : 'text-gray-400';
                    @endphp

                    <div class="flex items-center justify-between text-xs text-center">
                        <!-- TERKIRIM -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-8 h-8 flex items-center justify-center rounded-full {{ $terkirimIcon }}">
                                <ion-icon name="checkmark-outline"></ion-icon>
                            </div>
                            <p class="mt-1 font-medium {{ $terkirimText }}">Terkirim</p>
                        </div>

                        <div class="flex-1 h-[2px] bg-gray-200"></div>

                        <!-- PROSES -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-8 h-8 flex items-center justify-center rounded-full {{ $prosesIcon }}">
                                <ion-icon name="hourglass-outline"></ion-icon>
                            </div>
                            <p class="mt-1 font-medium {{ $prosesText }}">Proses</p>
                        </div>

                        <div class="flex-1 h-[2px] bg-gray-200"></div>

                        <!-- SELESAI -->
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-8 h-8 flex items-center justify-center rounded-full {{ $selesaiIcon }}">
                                <ion-icon name="checkmark-done-outline"></ion-icon>
                            </div>
                            <p class="mt-1 {{ $selesaiText }}">Selesai</p>
                        </div>

                    </div>

                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="bg-white p-6 rounded-xl shadow-sm border">

                        <h3 class="font-semibold mb-4">Detail Data</h3>

                        <div class="space-y-4 text-sm">

                            <div>
                                <p class="text-gray-400 text-xs">Nama Lengkap</p>
                                <p class="font-medium">{{ $berkas->pengajuan->nama }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400 text-xs">NISN</p>
                                <p class="font-medium">{{ $berkas->pengajuan->nisn }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400 text-xs">Email</p>
                                <p class="font-medium">{{ Auth::user()->email }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400 text-xs">Jenis Surat</p>
                                <p class="font-medium uppercase">
                                    {{ str_replace('_', ' ', $berkas->pengajuan->jenis_surat) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-400 text-xs">Alasan Permohonan</p>
                                <p class="font-medium">{{ $berkas->pengajuan->alasan }}</p>
                            </div>

                        </div>

                    </div>

                    <div class="flex flex-col gap-3 bg-white p-6 rounded-xl shadow-sm border">

                        <h3 class="font-semibold text-lg">Foto Persyaratan</h3>

                        <!-- FILE -->
                        <div class="border rounded-lg p-4 flex justify-between items-center">

                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-100 flex items-center justify-center rounded">
                                    <ion-icon name="document-outline"></ion-icon>
                                </div>

                                <div>
                                    <p class="text-sm font-medium">{{ $berkas->nama_file }}</p>
                                    <p class="text-xs text-gray-400">File Upload</p>
                                </div>
                            </div>

                            <a href="{{ asset('storage/berkas/' . $berkas->nama_file) }}" target="_blank"
                                class="text-blue-500 text-sm hover:underline">
                                Lihat
                            </a>
                        </div>

                        <!-- CATATAN ADMIN -->
                        <div class="flex flex-col gap-2">
                            <label class="text-xs text-gray-500 block mb-2">
                                Catatan Admin
                            </label>

                            <div class="bg-gray-100 p-6 rounded-lg text-sm">
                                {{ $berkas->pengajuan->catatan_admin ?? 'Tidak ada keterangan' }}
                            </div>
                        </div>

                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('permohonan.index') }}" class="px-5 py-2 bg-gray-200 rounded-lg text-sm">
                        Kembali
                    </a>
                </div>

            </div>

        </div>

    </div>

@endsection