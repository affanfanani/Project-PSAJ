@extends('layouts.app')

@section('title', 'Verifikasi Akun')

@section('content')

    <div class="flex min-h-screen bg-gray-100">

        @include('components.sideadmin')

        <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64 overflow-y-auto">

            <h1 class="text-3xl font-semibold mb-1">
                Verifikasi Akun Siswa
            </h1>
            <p class="text-gray-500 mb-6 text-sm">
                Pantau Verifikasi siswa Disini
            </p>

            <form method="GET" action="{{ route('admin.verifikasi') }}">
                <div class="bg-white p-4 rounded-xl shadow-sm mb-6">
                    <div class="flex flex-col md:flex-row gap-3 md:items-end">

                        <div class="flex-1">
                            <label class="text-xs text-gray-500">Filter menurut Nama</label>
                            <input type="text" name="search" placeholder="Nama Siswa" value="{{ request('search') }}"
                                class="w-full mt-1 px-3 py-2 border rounded-lg text-sm">
                        </div>

                        <div>
                            <label class="text-xs text-gray-500">Filter menurut Tanggal</label>
                            <input type="date" lang="id" name="date" value="{{ request('date') }}"
                                class="w-full mt-1 px-3 py-2 border rounded-lg text-sm">
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="bg-teal-900 text-white px-4 py-2 rounded-lg text-sm">
                                Filter
                            </button>

                            <a href="{{ route('admin.verifikasi') }}"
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
                            <th>Tanggal</th>
                            <th>Identitas</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y text-center">

                        @foreach ($users as $i => $user)
                            <tr>

                                <td class="py-4">{{ $i + 1 }}</td>

                                <td>
                                    <p class="text-sm">{{ $user->nama }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d M Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.identitas', $user->id) }}" class="text-blue-600 hover:underline">
                                        Lihat Detail
                                    </a>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>

        </div>

    </div>

@endsection