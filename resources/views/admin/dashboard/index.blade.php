@extends('layouts.app')

@section('title', 'Dashboard-Admin')

@section('content')

    <div class="flex">

        @include('components.sideadmin')

        <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64 overflow-y-auto">

            <h1 class="text-2xl md:text-3xl text-center font-semibold mb-2">
                Halo, Selamat Datang {{ $user }}!
            </h1>

            <p class="text-gray-500 text-center mb-6 text-sm md:text-base">
                Layanan Surat Digital
            </p>

            {{-- CARD --}}
            <div class="grid grid-cols-3 md:grid-cols-4 gap-4 md:gap-5 mb-8">

                <div class="bg-white p-4 rounded-xl shadow-sm">
                    <div class="mb-2 text-yellow-500 text-xl">
                        <ion-icon name="people-outline"></ion-icon>
                    </div>
                    <p class="text-gray-500 text-sm">Total Pengajuan</p>
                    <h2 class="text-2xl font-bold">{{ $totalPengajuan }}</h2>
                </div>

                <div class="bg-white p-4 rounded-xl shadow-sm">
                    <div class="mb-2 text-blue-400 text-xl">
                        <ion-icon name="construct-outline"></ion-icon>
                    </div>
                    <p class="text-gray-500 text-sm">Pengajuan Diproses</p>
                    <h2 class="text-2xl font-bold">{{ $proses }}</h2>
                </div>

                <div class="bg-white p-4 rounded-xl shadow-sm">
                    <div class="mb-2 text-green-500 text-xl">
                        <ion-icon name="checkmark-circle-outline"></ion-icon>
                    </div>
                    <p class="text-gray-500 text-sm">Pengajuan Selesai</p>
                    <h2 class="text-2xl font-bold">{{ $selesai }}</h2>
                </div>

                <div class="bg-white p-4 rounded-xl shadow-sm">
                    <div class="mb-2 text-red-500 text-xl">
                        <ion-icon name="close-circle-outline"></ion-icon>
                    </div>
                    <p class="text-gray-500 text-sm">Pengajuan Ditolak</p>
                    <h2 class="text-2xl font-bold">{{ $ditolak }}</h2>
                </div>

            </div>

            {{-- TABEL PENGAJUAN --}}
            <div class="bg-white rounded-xl shadow-sm p-4 mb-8 overflow-x-auto">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Rekap Data Pengajuan
                </h2>

                <table class="w-full text-center">

                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm">
                            <th class="py-3">No</th>
                            <th>Nama</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y text-sm">

                        @foreach ($pengajuan as $index => $item)
                            <tr>
                                <td class="py-3">{{ $index + 1 }}</td>

                                <td>{{ $item->user->nama }}</td>

                                <td>{{ $item->jenis_surat ?? '-' }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}
                                </td>

                                <td>
                                    @if ($item->status == 'diproses')
                                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">Diproses</span>
                                    @elseif ($item->status == 'ditolak')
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

            <div class="bg-white rounded-xl shadow-sm p-4 overflow-x-auto">

                <h2 class="text-lg font-semibold mb-4 text-gray-700">
                    Rekap Verifikasi Akun
                </h2>

                <table class="w-full text-center">

                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm">
                            <th class="py-3">No</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Status Siswa</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y text-sm">

                        @foreach ($verif as $i => $user)
                            <tr>

                                <td class="py-3">{{ $i + 1 }}</td>

                                <td>{{ $user->nama }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') }}
                                </td>

                                <td>

                                    <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs">
                                        {{ $user->status }}
                                    </span>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection