@extends('layouts.app')

@section('title', 'Verifikasi Siswa')

@section('content')

    <style>
        #preview1:target {
            display: flex;
        }
    </style>

    <div class="flex min-h-screen bg-gray-100">

        @include('components.sideadmin')

        <div class="flex-1 p-6 lg:ml-64">

            <h1 class="text-3xl font-semibold mb-1">Verifikasi Siswa</h1>
            <p class="text-gray-500 mb-6 text-sm">
                Informasi detail siswa
            </p>

           <div class="grid grid-cols-2 gap-6 items-stretch">

    <!-- KIRI -->
    <div class="bg-white p-6 rounded-xl shadow-sm border flex flex-col justify-between">

        <div>
            <h3 class="font-semibold mb-4 flex items-center gap-2">
                <ion-icon name="person-outline"></ion-icon>
                Detail Data
            </h3>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-gray-400 text-xs">Nama</p>
                    <p class="font-medium">{{ $user->nama }}</p>
                </div>

                <div>
                    <p class="text-gray-400 text-xs">Status</p>
                    <p class="font-medium">{{ $user->status }}</p>
                </div>
            </div>
        </div>

        <!-- BUTTON DI BAWAH -->
        <div class="flex gap-2 mt-6">
            <form action="{{ route('verifadmin.approve', $user->id) }}" method="POST">
                @method('put')
                @csrf
                <button type="submit" class="bg-teal-900 hover:bg-teal-800 text-white px-4 py-2 rounded-lg text-sm">
                    Approve request
                </button>
            </form>

            <form action="{{ route('verifadmin.reject', $user->id) }}" method="POST">
                @method('delete')
                @csrf
                <button onclick="return confirm('Are you sure you want to delete this item?');" type="submit" class="border border-red-500 text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg text-sm">
                    Reject with Feedback
                </button>
            </form>
        </div>

    </div>

    <!-- KANAN -->
    <div class="bg-white p-6 rounded-xl shadow-sm border flex flex-col ">

        <h3 class="font-semibold mb-4 flex items-center gap-2">
            <ion-icon name="document-outline"></ion-icon>
            Dokumen Pendukung
        </h3>

        @if ($user->file_permohonan)
            <div class="flex flex-col gap-4 justify-between">

                <!-- KIRI -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gray-100 flex items-center justify-center rounded">
                        <ion-icon name="document-outline"></ion-icon>
                    </div>

                    <div>
                        <p class="text-sm font-medium">
                            {{ basename($user->file_permohonan) }}
                        </p>
                        <p class="text-xs text-gray-400">
                            File upload user
                        </p>
                    </div>
                </div>

                <!-- KANAN -->
                <div class="flex items-center gap-3 whitespace-nowrap">
                    <a href="{{ route('admin.berkas.view', $user->id) }}" 
                       target="_blank" 
                       class="text-blue-500 text-sm hover:underline">
                       Lihat
                    </a>

                    <a href="{{ route('admin.berkas.download', $user->id) }}" 
                       class="text-sm text-blue-500 hover:underline">
                       Download
                    </a>
                </div>

            </div>
        @else
            <p class="text-gray-400 text-sm">Tidak ada dokumen</p>
        @endif

    </div>

</div>
        <div class="flex justify-end mt-6">
            <a href="/admin/verifadmin" class="px-5 py-2 bg-gray-200 rounded-lg text-sm hover:bg-gray-300">
                Kembali
            </a>
        </div>

    </div>

    </div>

    <div id="preview1" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">


        <div class="bg-white p-4 rounded-lg relative max-w-lg w-full">

            <img src="{{ route('admin.berkas.view', $user->id) }}" class="w-full rounded-lg" alt="Dokumen">

            <a href="#" class="absolute top-2 right-2 bg-white px-3 py-1 rounded shadow text-sm">
                ✕
            </a>

        </div>

    </div>

@endsection