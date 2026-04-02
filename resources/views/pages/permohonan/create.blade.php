@extends('layouts.app')

@section('title', 'Permohonan')

@section('content')

@php
    $jenis = request('jenis_surat');
@endphp

<div class="bg-gray-100 min-h-screen flex">

    @include('components.sidebar')

    <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64">
        <h2 class="text-3xl text-center mb-2 font-semibold text-gray-800">
            Form Pengajuan Surat
        </h2>

        <p class="text-sm text-center text-gray-500 mb-6">
            Silakan lengkapi form untuk pengajuan
        </p>

        <div class="flex gap-8 max-w-6xl mx-auto items-start">

            <div class="flex-1 bg-white rounded-xl shadow-md p-6">

                <form method="GET">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="text-sm text-gray-700">Nama</label>
                            <input type="text" name="nama"
                                class="w-full mt-1 border rounded-md px-3 py-2 text-sm"
                                value="{{ request('nama') }}">
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">Nisn</label>
                            <input type="text" name="nisn"
                                class="w-full mt-1 border rounded-md px-3 py-2 text-sm"
                                value="{{ request('nisn') }}">
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">Kelas</label>
                            <input type="text" name="kelas"
                                class="w-full mt-1 border rounded-md px-3 py-2 text-sm"
                                value="{{ request('kelas') }}">
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">Jenis Surat</label>

                            <select name="jenis_surat"
                                class="w-full mt-1 border rounded-md px-3 py-2 text-sm">

                                <option disabled {{ $jenis ? '' : 'selected' }}>
                                    Pilih Jenis Surat
                                </option>

                                <option value="legalisir_ijazah"
                                    {{ $jenis == 'legalisir_ijazah' ? 'selected' : '' }}>
                                    Legalisir Ijazah
                                </option>

                                <option value="skl"
                                    {{ $jenis == 'skl' ? 'selected' : '' }}>
                                    Surat Keterangan Lulus (SKL)
                                </option>

                            </select>

                            <button type="submit"
                                class="mt-2 text-xs px-3 py-1 bg-gray-200 rounded">
                                Tampilkan Persyaratan
                            </button>
                        </div>

                    </div>

                </form>

                <form method="GET" action="{{ route('permohonan.detail') }}" enctype="multipart/form-data">

                    <input type="hidden" name="jenis_surat" value="{{ $jenis }}">
                    <input type="hidden" name="nama" value="{{ request('nama') }}">
                    <input type="hidden" name="nisn" value="{{ request('nisn') }}">
                    <input type="hidden" name="kelas" value="{{ request('kelas') }}">

                    <div class="mt-6">
                        <label class="text-sm text-gray-700">Alasan</label>
                        <textarea name="alasan" rows="4"
                            class="w-full mt-1 border rounded-md px-3 py-2 text-sm">{{ request('alasan') }}</textarea>
                    </div>

                    <div class="mt-6">
                        <label class="text-sm text-gray-700">Upload Foto Persyaratan</label>

                        <label class="flex flex-col items-center justify-center w-full border-2 border-dashed border-gray-300 rounded-lg p-8 cursor-pointer hover:bg-gray-50 transition">
                            <input type="file" name="file_permohonan" class="hidden">
                            <p class="text-sm text-gray-500">Klik untuk upload file</p>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="reset"
                            class="bg-red-500 text-white
                             text-sm px-4 py-2 rounded-md">
                            Batalkan
                        </button>

                        <button type="submit"
                            class="px-5 py-2 text-sm bg-teal-900 text-white rounded-md">
                            Kirim
                        </button>
                    </div>

                </form>

            </div>

            @if($jenis)
            <div class="w-[260px] bg-white border rounded-xl p-5 h-fit shadow-sm">

                <h3 class="text-sm font-semibold mb-4">
                    Persyaratan Pengajuan
                </h3>

                <div class="flex items-start gap-3">

                    <div class="w-6 h-6 bg-green-100 text-green-600 flex items-center justify-center rounded-full">
                        ✔
                    </div>

                    <div>
                        @if($jenis == 'legalisir_ijazah')
                            <p class="text-sm font-medium text-gray-800">Ijazah Asli</p>
                            <p class="text-xs text-gray-500">Upload foto ijazah asli</p>
                        @elseif($jenis == 'skl')
                            <p class="text-sm font-medium text-gray-800">Surat Keterangan Lulus</p>
                            <p class="text-xs text-gray-500">Upload SKL dari sekolah</p>
                        @endif
                    </div>

                </div>

            </div>
            @endif

        </div>

    </div>

</div>

@endsection