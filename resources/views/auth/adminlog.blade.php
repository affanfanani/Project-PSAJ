@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')

<div class="w-full min-h-screen flex flex-col md:flex-row bg-gray-100">

    <div class="w-full md:w-1/2 flex items-center justify-center px-6 md:px-16 py-12">
        <div class="w-full max-w-md mx-auto">

            <h1 class="text-2xl md:text-3xl text-center font-semibold text-teal-900 mb-8">
                Login Admin
            </h1>

            <form method="POST" action="/login-admin">
                @csrf

                <div class="mb-4">
                    <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                        <ion-icon name="person-outline" class="text-teal-900 mr-3"></ion-icon>
                        <input type="text" name="username" placeholder="Username"
                            class="bg-transparent outline-none w-full text-sm">
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex items-center bg-gray-200 rounded-lg px-4 py-3">
                        <ion-icon name="lock-closed-outline" class="text-teal-900 mr-3"></ion-icon>
                        <input type="password" name="password" placeholder="Password"
                            class="bg-transparent outline-none w-full text-sm">
                    </div>
                </div>

                <button type="submit" class="w-full bg-teal-900 text-white py-3 rounded-lg font-medium hover:bg-teal-800 transition">
                    Login
                </button>

            </form>

            
        </div>
    </div>

        <div class="md:w-1/2 h-64 md:h-auto">
        <img src="{{ asset('images/bg.jpg') }}" 
             class="w-full h-full object-cover">
    </div>

</div>

@endsection