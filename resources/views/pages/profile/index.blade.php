@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="flex min-h-screen bg-gray-100">

    @include('components.sidebar')

<div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64">
        <!-- TITLE -->
        <h2 class="text-3xl text-center mb-3 font-semibold">Profil Saya</h2>
        <p class="text-sm text-center text-gray-400 mb-6">
            ini adalah Halaman Profil Saya
        </p>

        <div class="max-w-6xl mx-auto space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border flex items-center gap-5">

                    <img src="{{ asset('images/bg.jpg') }}" 
                     class="w-20 h-20 rounded-lg object-cover">

                
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $nama ?? 'Dewa Maulana RIIZZ' }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        Kelas : {{ $kelas ?? 'XII RPL 2' }}
                    </p>

                    <span class="inline-block mt-2 px-3 py-1 text-xs rounded-full bg-green-100 text-green-600">
                        Siswa Aktif
                    </span>
                </div>

            </div>


            <div class="bg-white p-6 rounded-xl shadow-sm border">

                <h3 class="font-semibold mb-4 text-gray-800">
                    Informasi Pribadi
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">

                    <div>
                        <p class="text-gray-400 text-xs mb-1">Username</p>
                        <p class="font-medium text-gray-800">
                            {{ $username ?? 'Dewa Maulana RIZZ' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-400 text-xs mb-1">Status</p>
                        <p class="font-medium text-gray-800">
                            Active Student
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-400 text-xs mb-1">(Kelas)</p>
                        <p class="font-medium text-gray-800">
                            {{ $kelas ?? 'XII RPL 3' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection