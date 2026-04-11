@extends('layouts.app')

@section('title', 'Permohonan Saya')

@section('content')

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    @php
        $status = request('status');

        // always scope to authenticated user's pengajuan
        $query = \App\Models\Pengajuan::where('user_id', auth()->id());

        if ($status) {
            // map UI filters to backend status values
            if ($status === 'pending') {
                // backend may use 'pending' and 'diproses' for in-progress
                $query->whereIn('status', ['pending', 'diproses']);
            } else {
                $query->where('status', $status);
            }
        }

        // newest first
        $data = $query->latest()->get();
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

                <a href="{{ route('permohonan.index', ['status' => 'pending']) }}"
                    class="whitespace-nowrap {{ $status == 'pending' ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                    Diproses
                </a>

                <a href="{{ route('permohonan.index', ['status' => 'ditolak']) }}"
                    class="whitespace-nowrap {{ $status == 'ditolak' ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                    Ditolak
                </a>

                <a href="{{ route('permohonan.index', ['status' => 'disetujui']) }}"
                    class="whitespace-nowrap {{ $status == 'disetujui' ? 'border-b-2 border-teal-900 pb-1 font-medium' : 'text-gray-500' }}">
                    Disetujui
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

                     
                        
                        @forelse ($data as $item)
                            <tr>
                                <td class="py-4">{{ $loop->iteration }}</td>

                                <td>{{ $item->jenis_surat }}</td>

                                <td>
                                    {{ optional($item->created_at)->translatedFormat('d F Y') }}
                                </td>

                                <!-- STATUS (SUDAH DISAMAKAN) -->
                                <td>
                                    @if (in_array($item->status, ['pending', 'diproses']))
                                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">
                                            Diproses
                                        </span>
                                    @elseif ($item->status == 'ditolak')
                                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">
                                            Ditolak
                                        </span>
                                    @elseif ($item->status == 'disetujui')
                                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                <!-- AKSI -->
                                <td>
                                    <a href="{{ route('permohonan.detail', $item->id) }}"
                                        class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs hover:bg-yellow-200 transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-gray-500">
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