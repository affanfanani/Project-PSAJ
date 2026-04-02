@extends('layouts.app')

@section('title', 'Dashboard-Admin')

@section('content')

<div class="flex">

    @include('components.sideadmin')

    <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64 overflow-y-auto">

        <h1 class="text-2xl md:text-3xl text-center font-semibold mb-2">
            Halo, Selamat Pagi {{ $user ?? 'Admin' }}!
        </h1>

        <p class="text-gray-500 text-center mb-6 text-sm md:text-base">
            Layanan Surat Digital
        </p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-5 mb-8">

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-yellow-500 text-xl">
                    <ion-icon name="people-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Total Pengajuan</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $proses ?? 5 }}</h2>
            </div>

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-blue-400 text-xl">
                    <ion-icon name="construct-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Total Verifikasi</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $siap ?? 5 }}</h2>
            </div>

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-green-500 text-xl">
                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Selesai Verifikasi</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $selesai ?? 5 }}</h2>
            </div>

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-green-500 text-xl">
                    <ion-icon name="document-text-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Selesai Pengajuan</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $selesai ?? 5 }}</h2>
            </div>

        </div>

     
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 mb-8 overflow-x-auto">

            <h2 class="text-base md:text-lg font-semibold mb-4 text-gray-700">
                Rekap Data Pengajuan
            </h2>

            <table class="w-full text-center min-w-[500px]">

                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm">
                        <th class="py-3">No</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y text-sm">

                    @php
                        $data = [
                            ['nama' => 'Andi Maulana', 'jenis' => 'Legalisir Ijazah','tanggal' => '2026-10-12','status' => 'diproses'],
                            ['nama' => 'Budi Santoso', 'jenis' => 'Surat Aktif Kuliah','tanggal' => '2026-10-10','status' => 'ditolak'],
                            ['nama' => 'Citra Dewi', 'jenis' => 'Surat Keterangan Lulus','tanggal' => '2026-10-08','status' => 'selesai'],
                        ];
                    @endphp

                    @foreach ($data as $index => $item)
                    <tr>
                        <td class="py-4">{{ $index + 1 }}</td>

                        <td>{{ $item['nama'] }}</td>

                        <td>{{ $item['jenis'] }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}
                        </td>

                        <td>
                            @if ($item['status'] == 'diproses')
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">Diproses</span>
                            @elseif ($item['status'] == 'ditolak')
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">Ditolak</span>
                            @else
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 overflow-x-auto">

            <h2 class="text-base md:text-lg font-semibold mb-4 text-gray-700">
                Rekap Verifikasi Akun
            </h2>

            <table class="w-full text-center min-w-[500px]">

                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm">
                        <th class="py-3">No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Status Siswa</th>
                        <th>Status Verifikasi</th>
                    </tr>
                </thead>

                <tbody class="divide-y text-sm">

                    @php
                    $verif = [
                        ['nama'=>'Andi Maulana','tanggal'=>'2026-10-12','status_siswa'=>'aktif','status'=>'pending'],
                        ['nama'=>'Budi Santoso','tanggal'=>'2026-10-11','status_siswa'=>'tidak aktif','status'=>'pending'],
                    ];
                    @endphp

                    @foreach ($verif as $i => $item)
                    <tr>

                        <td class="py-4">{{ $i + 1 }}</td>

                        <td>{{ $item['nama'] }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}
                        </td>

                        <!-- STATUS SISWA TANPA WARNA -->
                        <td>
                            {{ ucfirst($item['status_siswa']) }}
                        </td>

                        <!-- STATUS VERIFIKASI -->
                        <td>
                            @if ($item['status'] == 'pending')
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs">
                                    Pending
                                </span>
                            @elseif ($item['status'] == 'diterima')
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                                    Diterima
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">
                                    Ditolak
                                </span>
                            @endif
                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection