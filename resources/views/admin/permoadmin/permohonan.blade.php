@extends('layouts.app')

@section('title', 'Permohonan Surat')

@section('content')

<div class="flex min-h-screen bg-gray-100">

    @include('components.sideadmin')

    <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64 overflow-y-auto">

        <h1 class="text-3xl font-semibold mb-1">
            Permintaan Permohonan Siswa
        </h1>
        <p class="text-gray-500 mb-6 text-sm">
            Pantau Permohonan Disini
        </p>

        <div class="bg-white p-4 rounded-xl shadow-sm mb-6">
            <div class="flex flex-col md:flex-row gap-3 md:items-end">

                <div class="flex-1">
                    <label class="text-xs text-gray-500">Search by Name</label>
                    <input type="text" placeholder="Nama Siswa"
                        class="w-full mt-1 px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-teal-600">
                </div>

                <div>
                    <label class="text-xs text-gray-500">Filter by Date</label>
                    <input type="date"
                        class="w-full mt-1 px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-teal-600">
                </div>

                <div class="flex gap-2">
                    <button class="bg-teal-900 text-white px-4 py-2 rounded-lg text-sm">
                        Apply Filters
                    </button>
                    <button class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                        Reset
                    </button>
                </div>

            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 overflow-x-auto">

            <table class="w-full min-w-[700px] text-sm">

                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-center">
                        <th class="py-3">No</th>
                        <th>Siswa</th>
                        <th>Jenis Surat</th>
                        <th>Tanggal</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody class="divide-y text-center">

                    @php
                    $verif = [
                        ['nama'=>'Andi Maulana','kelas'=>'XII RPL 2','jenis'=>'Legalisir Ijazah','tanggal'=>'2026-10-12'],
                        ['nama'=>'Budi Santoso','kelas'=>'XII RPL 1','jenis'=>'Surat Aktif','tanggal'=>'2026-10-11'],
                        ['nama'=>'Citra Dewi','kelas'=>'XII RPL 3','jenis'=>'SKL','tanggal'=>'2026-10-10'],
                    ];
                    @endphp

                    @foreach ($verif as $i => $item)
                    <tr>

                        <td class="py-4">{{ $i + 1 }}</td>

                        <td>
                            <p class="text-sm ">{{ $item['nama'] }}</p>
                            <p class="text-xs text-gray-400">{{ $item['kelas'] }}</p>
                        </td>

                        <td>{{ $item['jenis'] }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d M Y') }}
                        </td>

                        <td>
                            <a href="{{ route('admin.permohonan.detail', [
                                    'nama' => $item['nama'],
                                    'kelas' => $item['kelas'],
                                    'jenis' => $item['jenis'],
                                    'tanggal' => $item['tanggal']
                                ]) }}"
                                class="text-blue-600 hover:underline font-medium">
                                View Detail
                            </a>
                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection