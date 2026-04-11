@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

<div class="min-h-screen bg-gray-100 relative">

    @include('components.sidebar')

    <!-- MAIN -->
    <div class="md:ml-64 p-4 md:p-8 pt-16 md:pt-8">

        <!-- TITLE -->
        <h1 class="text-xl md:text-3xl text-center font-semibold mb-2">
            Halo, Selamat Datang {{ auth()->user()->name }}!
        </h1>

        <p class="text-gray-500 text-center mb-6 text-sm md:text-base">
            Layanan Surat Digital
        </p>

        <!-- CARD -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-6 mb-8">

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-yellow-500 text-lg md:text-xl">
                    <ion-icon name="time-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Sedang diproses</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $proses }}</h2>
            </div>

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-red-400 text-lg md:text-xl">
                    <ion-icon name="close-circle-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Ditolak</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $ditolak }}</h2>
            </div>

            <div class="bg-white p-4 md:p-5 rounded-xl shadow-sm">
                <div class="mb-2 text-green-500 text-lg md:text-xl">
                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                </div>
                <p class="text-gray-500 text-sm">Selesai</p>
                <h2 class="text-xl md:text-2xl font-bold">{{ $selesai }}</h2>
            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl shadow-sm p-4 overflow-x-auto">

            <table class="w-full text-center min-w-[500px]">

                <!-- HEADER -->
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-sm">
                        <th class="py-3">No</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y text-sm">

                    @forelse ($data as $item)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="py-4">{{ $loop->iteration }}</td>

                        <td>
                            {{ strtoupper(str_replace('_', ' ', $item->jenis_surat)) }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y') }}
                        </td>

                        <td>
                            @if ($item->status == 'diproses')
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">
                                    Diproses
                                </span>
                            @elseif ($item->status == 'ditolak')
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">
                                    Ditolak
                                </span>
                            @else
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                                    Selesai
                                </span>
                            @endif
                        </td>

                        @empty
                    </tr>
                    <tr>
                        <td colspan="4" class="py-4 text-gray-500">
                            Belum ada data permohonan
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection