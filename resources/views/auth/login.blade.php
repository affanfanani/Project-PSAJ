@extends('layouts.app')

@section('title', 'Login')

@section('content')


    <div class="flex flex-col md:flex-row min-h-screen bg-gray-100">

        <!-- FORM LOGIN -->
        <div class="md:w-1/2 flex items-center justify-center px-6 md:px-16 py-12">
            <div class="w-full max-w-md">

                <h1 class="text-2xl md:text-3xl font-semibold text-teal-900 mb-8 text-center">
                    Login Peserta Didik
                </h1>
                @if(session('error'))
                    <div class="alert alert-error bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <h3 class="font-semibold text-red-600 text-lg">Error</h3>{{ session('error') }}
                    </div>
                @endif
                @if(session('verif'))
                    <div class="alert alert-error bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative">
                        <h3 class="font-semibold text-red-600 text-lg">Verifikasi</h3>{{ session('verif') }}
                    </div>
                @endif
                <form method="POST" action="/login">
                    @csrf
                    <input type="hidden" name="type" value="admin">

                    <div class="mb-4">
                        <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                            <ion-icon name="person-outline" class="text-teal-900 mr-3"></ion-icon>
                            <label for="email" class="sr-only"></label>
                            <input type="email" id="email" name="email" placeholder="Masukkan Email"
                                value="{{ old('email') }}" class="bg-transparent outline-none w-full text-sm">
                        </div>
                    </div>


                    <div class="mb-4">
                        <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                            <ion-icon name="lock-closed-outline" class="text-teal-900 mr-3"></ion-icon>
                            <label for="password" class="sr-only"></label>
                            <input type="password" id="password" name="password" placeholder="Buat Password"
                                class="bg-transparent outline-none w-full text-sm">
                        </div>
                        @error('password')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="w-full bg-teal-900 text-white py-3 rounded-lg font-medium hover:bg-teal-800 transition">
                        Login
                    </button>
                </form>

                <div
                    class="flex flex-col md:flex-row justify-between items-center mt-6 gap-2 md:gap-0 text-center md:text-left">
                    <p class="text-sm text-gray-600">
                        Belum Punya Akun?
                        <a href="/register" class="text-teal-900 font-medium">Daftar Akun</a>
                    </p>

                </div>

            </div>
        </div>

        <div class="md:w-1/2 h-64 md:h-auto">
            <img src="{{ asset('images/bg.jpg') }}" class="w-full h-full object-cover">
        </div>

    </div>

@endsection