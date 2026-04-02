@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="flex flex-col md:flex-row min-h-screen bg-gray-100">

    <div class="md:w-1/2 flex items-center justify-center px-6 md:px-16 py-12">
        <div class="w-full max-w-md">

            <h1 class="text-2xl md:text-3xl text-center font-semibold text-teal-900 mb-8">
                Register Peserta Didik
            </h1>

            <form method="POST" action="/register" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                        <ion-icon name="person-circle-outline" class="text-teal-900 mr-3"></ion-icon>
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap"
                            class="bg-transparent outline-none w-full text-sm">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                        <ion-icon name="person-outline" class="text-teal-900 mr-3"></ion-icon>
                        <input type="text" name="email" placeholder="Buat username"
                            class="bg-transparent outline-none w-full text-sm">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                        <ion-icon name="lock-closed-outline" class="text-teal-900 mr-3"></ion-icon>
                        <input type="password" name="password" placeholder="Buat password"
                            class="bg-transparent outline-none w-full text-sm">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="relative">
                        <select name="status" class="appearance-none w-full bg-gray-200 px-4 py-3 rounded-lg text-sm text-gray-700 outline-none cursor-pointer">
                            <option value="" disabled selected>Pilih status</option>
                            <option value="aktif">Aktif</option>
                            <option value="tidak_aktif">Tidak Aktif</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-600">
                            <ion-icon name="chevron-down-outline"></ion-icon>
                        </div>
                    </div>
                </div>

                <div class="mt-6 mb-6">
                    <label class="text-sm text-gray-700 mb-2 block">
                        Upload Foto 
                        <span class="text-sm text-gray-400">(Kartu Pelajar / Ijazah / SKL)</span>
                    </label>
                    <label class="flex flex-col bg-gray-200 items-center justify-center w-full border-2 border-dashed border-gray-300 rounded-lg p-8 cursor-pointer hover:bg-gray-50 transition">
                        <input type="file" name="file_permohonan" class="hidden">
                        <p class="text-sm text-gray-500">Klik untuk upload file</p>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-teal-900 text-white py-3 rounded-lg font-medium hover:bg-teal-800 transition">
                    Daftar
                </button>

            </form>

            <p class="text-sm text-gray-600 mt-6 text-center">
                Sudah punya akun?
                <a href="/login" class="text-teal-900 font-medium">Masuk ke Akun</a>
            </p>

        </div>
    </div>

    <div class="md:w-1/2 h-64 md:h-auto">
        <img src="{{ asset('images/bg.jpg') }}" 
             class="w-full h-full object-cover">
    </div>

</div>

@endsection