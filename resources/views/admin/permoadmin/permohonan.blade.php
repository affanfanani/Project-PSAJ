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

       <form method="GET" action="{{ route('permoadmin.permohonan') }}">
                <div class="bg-white p-4 rounded-xl shadow-sm mb-6">
                    <div class="flex flex-col md:flex-row gap-3 md:items-end">

                        <div class="flex-1">
                            <label class="text-xs text-gray-500">Filter menurut Nama</label>
                            <input type="text" name="search" placeholder="Nama Siswa" value="{{ request('search') }}"
                                class="w-full mt-1 px-3 py-2 border rounded-lg text-sm">
                        </div>

                        <div>
                            <label class="text-xs text-gray-500">Filter menurut Tanggal</label>
                            <input type="date" name="date" value="{{ request('date') }}"
                                class="w-full mt-1 px-3 py-2 border rounded-lg text-sm">
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-teal-900 text-white px-4 py-2 rounded-lg text-sm">
                                Filter
                            </button>

                            <a href="{{ route('permoadmin.permohonan') }}"
                                class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                                Hapus
                            </a>
                        </div>

                    </div>
                </div>
            </form>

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

                    @foreach ($pengajuan as $i)
                        <tr>

                            <td class="py-4">{{ $loop->iteration }}</td>

                            <td>
                                <p class="text-sm">{{ $i->user->nama ?? '-' }}</p>
                            </td>
                            <td>{{ $i->jenis_surat ?? '-' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($i->created_at)->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('permoadmin.detail', $i->id) }}" class="text-blue-600">Lihat</a>
                            </td>

                        </tr>
                    @endforeach

                </tbody>