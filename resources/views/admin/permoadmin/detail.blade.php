@extends('layouts.app')

@section('title', 'Detail Permohonan')

@section('content')

@php
$data = [
'nama' => 'Andi Maulana',
'kelas' => 'XII RPL 2',
'nisn' => '0091827364',
'jenis' => 'Legalisir Ijazah',
'tanggal' => '2026-10-12'
];
@endphp

<style>
#preview1:target,
#preview2:target {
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

                <div class="w-full lg:w-1/4 border-r pr-4">

                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('images/bg.jpg') }}"
                            class="w-20 h-20 rounded-lg object-cover mb-3">

                        <h2 class="font-semibold">{{ $data['nama'] }}</h2>
                        <p class="text-xs text-gray-500">SMKN 10 SURABAYA</p>
                    </div>

                    <div class="mt-4 text-sm text-center space-y-1">
                        <p><span class="text-gray-500">NISN</span> : {{ $data['nisn'] }}</p>
                        <p><span class="text-gray-500">Kelas</span> : {{ $data['kelas'] }}</p>
                    </div>

                </div>

                <div class="flex-1">

                    <div class="flex justify-between items-center mb-4">
                        <span class="bg-blue-100 text-blue-600 text-xs px-3 py-1 rounded-full">
                            DIPROSES
                        </span>

                        <p class="text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($data['tanggal'])->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <h2 class="text-xl font-semibold mb-4">
                        {{ $data['jenis'] }}
                    </h2>

                    <div class="mb-4">
                        <label class="text-xs text-gray-500">ALASAN PERMOHONAN</label>
                        <div class="bg-gray-100 p-3 rounded-lg text-sm mt-1">
                            Saya membutuhkan surat ini untuk keperluan administrasi kampus.
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

                        <div class="bg-gray-100 p-4 rounded-lg flex justify-between items-center">
                            <div>
                                <p class="font-medium text-sm">Kartu Mahasiswa.jpg</p>
                                <p class="text-xs text-gray-500">2.4 MB</p>
                            </div>
                            <a href="#preview1" class="text-blue-500 text-sm hover:underline">
                                Lihat
                            </a>
                        </div>

                        <div class="bg-gray-100 p-4 rounded-lg flex justify-between items-center">
                            <div>
                                <p class="font-medium text-sm">Ijazah.jpg</p>
                                <p class="text-xs text-gray-500">1.8 MB</p>
                            </div>
                            <a href="#preview2" class="text-blue-500 text-sm hover:underline">
                                Lihat
                            </a>
                        </div>

                    </div>

                    <div class="mb-6">
                        <label class="text-xs text-gray-500">ADMIN NOTES</label>
                        <textarea
                            class="w-full mt-1 p-4 border rounded-xl text-sm h-40 resize-none focus:ring-2 focus:ring-teal-600"
                            placeholder="Tulis catatan untuk permohonan ini..."></textarea>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <button class="bg-teal-900 hover:bg-teal-800 text-white px-6 py-2 rounded-lg text-sm">
                            Approve Request
                        </button>

                        <button class="border border-red-500 text-red-500 hover:bg-red-50 px-6 py-2 rounded-lg text-sm">
                            Reject with Feedback
                        </button>

                    </div>

                    <div class="flex justify-end mt-6">
                        <a href="/admin/permohonan"
                            class="px-5 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300">
                            Kembali
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div id="preview1" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
    <div class="bg-white p-4 rounded-lg relative max-w-lg w-full">
        <img src="{{ asset('images/bg.jpg') }}" class="w-full rounded-lg">
        <a href="#" class="absolute top-2 right-2 bg-white px-3 py-1 rounded shadow text-sm">✕</a>
    </div>
</div>

<div id="preview2" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">
    <div class="bg-white p-4 rounded-lg relative max-w-lg w-full">
        <img src="{{ asset('images/bg.jpg') }}" class="w-full rounded-lg">
        <a href="#" class="absolute top-2 right-2 bg-white px-3 py-1 rounded shadow text-sm">✕</a>
    </div>
</div>

@endsection