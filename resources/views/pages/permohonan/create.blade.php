@extends('layouts.app')

@section('title', 'Permohonan')

@section('content')

    <div class="bg-gray-100 min-h-screen flex">

        @include('components.sidebar')

        


        <div class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-64">

            <h2 class="text-3xl text-center mb-2 font-semibold text-gray-800">
                Form Pengajuan Surat
            </h2>

            <p class="text-sm text-center text-gray-500 mb-6">
                Silakan lengkapi form untuk pengajuan
            </p>

            <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md p-6">

                <form action="{{ route('permohonan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-sm text-gray-800">Nama</label>
                            <input type="text" name="nama" value="{{ Auth::user()->nama }}"
                                class="w-full mt-1 border rounded-md px-4 py-2 text-sm" readonly>
                        </div>

                        <div>
                            <label class="text-sm text-gray-700">NISN</label>
                            <input type="text" name="nisn" class="w-full mt-1 border rounded-md px-3 py-2 text-sm" required>
                        </div>

                        <div>
                            <label class="text-sm text-gray-800">Email</label>
                            <input type="text" name="email" value="{{ Auth::user()->email }}"
                                class="w-full mt-1 border rounded-md px-4 py-2 text-sm" readonly>
                        </div>


                        <div>
                            <label class="text-sm text-gray-700">Jenis Surat</label>
                            <select name="jenis_surat" class="w-full mt-1 border rounded-md px-3 py-2 text-sm" required>

                                <option disabled selected>Pilih Jenis Surat</option>
                                @if (Auth::user()->status == 'aktif')
                                    <option value="KTP">KTP</option>
                                @else
                                    <option value="Legalisir Ijazah">Legalisir Ijazah</option>
                                    <option value="SKL">Surat Keterangan Lulus (SKL)</option>
                                @endif
                            </select>
                        </div>

                    </div>

                    <div class="mt-6">
                        <label class="text-sm text-gray-700">Alasan</label>
                        <textarea name="alasan" rows="4" class="w-full mt-1 border rounded-md px-3 py-2 text-sm"
                            required></textarea>
                    </div>

                    <div class="mt-6">
                        <label class="text-sm text-gray-700">Upload File</label>
                        <input type="file" name="file_permohonan"
                            class=" text-center justify-center w-full mt-2 border p-6 rounded" required>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" onclick="window.history.back()"
                            class="bg-red-500 text-white text-sm px-4 py-2 rounded-md">
                            Batalkan
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm bg-teal-900 text-white rounded-md">
                            Kirim
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection