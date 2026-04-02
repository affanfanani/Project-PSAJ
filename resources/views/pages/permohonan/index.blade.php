@extends('layouts.app')

@section('title', 'Permohonan Saya')

@section('content')

@php
    $status = request('status');

    $data = [
        ['jenis' => 'Legalisir Ijazah', 'tanggal' => '2026-10-12', 'status' => 'diproses'],
        ['jenis' => 'Surat Aktif Kuliah', 'tanggal' => '2026-10-10', 'status' => 'ditolak'],
        ['jenis' => 'Surat Keterangan Lulus', 'tanggal' => '2026-10-08', 'status' => 'selesai'],
        ['jenis' => 'Surat Keterangan Lulus', 'tanggal' => '2026-10-08', 'status' => 'selesai'],
    ];
@endphp

<div class="min-h-screen bg-gray-100">

    @include('components.sidebar')

    <div class="md:ml-64 p-4 md:p-8 pt-16 md:pt-8">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

            <div>
                <h2 class="text-xl md:text-3xl mb-2 font-semibold text-gray-800">
                    Permohonan Saya
                </h2>
                <p class="text-sm text-gray-500">
                    Pantau status permohonan surat resmi anda di sini.
                </p>
            </div>

            <a href="{{ route('permohonan.create') }}"
               class="w-full md:w-auto text-center px-4 py-2 bg-teal-900 text-white text-sm rounded-lg">
                Permohonan Baru
            </a>

        </div>

        <!-- FILTER -->
        <div class="flex gap-4 md:gap-6 text-sm mb-4 overflow-x-auto">

            <a href="{{ route('permohonan.index') }}"
               class="whitespace-nowrap {{ !$status ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                Semua
            </a>

            <a href="{{ route('permohonan.index', ['status' => 'diproses']) }}"
               class="whitespace-nowrap {{ $status == 'diproses' ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                Diproses
            </a>

            <a href="{{ route('permohonan.index', ['status' => 'selesai']) }}"
               class="whitespace-nowrap {{ $status == 'selesai' ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                Selesai
            </a>

            <a href="{{ route('permohonan.index', ['status' => 'ditolak']) }}"
               class="whitespace-nowrap {{ $status == 'ditolak' ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                Ditolak
            </a>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 overflow-x-auto">

            <table class="w-full text-center min-w-[600px]">

                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm">
                        <th class="py-3">No</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y text-sm">

                    @php $no = 1; @endphp

                    @foreach ($data as $item)
                        @if(!$status || $item['status'] == $status)
                        <tr>

                            <td class="py-4">{{ $no++ }}</td>

                            <td>{{ $item['jenis'] }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}
                            </td>

                            <!-- STATUS (SUDAH DISAMAKAN) -->
                            <td>
                                @if ($item['status'] == 'diproses')
                                    <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">
                                        Diproses
                                    </span>
                                @elseif ($item['status'] == 'ditolak')
                                    <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                                        Selesai
                                    </span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td>
                                <a href="{{ route('permohonan.detail', [
                                    'nama' => 'Budi',
                                    'nisn' => '123',
                                    'kelas' => 'Alumni',
                                    'jenis_surat' => 'legalisir_ijazah',
                                    'alasan' => 'Kerja'
                                ]) }}"
                                class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs hover:bg-yellow-200 transition">
                                    Detail
                                </a>
                            </td>

                        </tr>
                        @endif
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection