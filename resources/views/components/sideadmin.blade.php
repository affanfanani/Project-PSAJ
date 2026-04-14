@php
    function navActive($path)
    {
        return request()->is($path)
            ? 'bg-white text-teal-900 font-medium'
            : 'hover:bg-teal-800';
    }
@endphp

<div class="relative">

    <input type="checkbox" id="menu-toggle" class="hidden peer">

    <label for="menu-toggle" class="md:hidden fixed top-4 left-4 z-50 bg-teal-900 text-white 
               w-10 h-10 flex items-center justify-center 
               rounded-lg shadow cursor-pointer">
        <ion-icon name="menu-outline"></ion-icon>
    </label>

    <label for="menu-toggle" class="fixed inset-0 bg-black/40 hidden 
               peer-checked:block md:hidden z-40 cursor-pointer">
    </label>

    <aside class="fixed top-0 left-0 w-64 h-full bg-teal-900 text-white
               transform -translate-x-full
               peer-checked:translate-x-0
               md:translate-x-0
               transition duration-300 z-50 flex flex-col justify-between">

        <div>
            <div class="p-5 border-b border-teal-800">
                <h1 class="font-bold mb-2 text-xl">Pengajuan Digital</h1>
                <p class="text-xs opacity-70">Admin</p>
            </div>

            <nav class="mt-4 space-y-2 px-3 text-sm">

                <a href="/admin/dashboard"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg {{ navActive('admin/dashboard') }}">
                    <ion-icon name="home-outline"></ion-icon>
                    Dashboard
                </a>

                <a href="/admin/verifadmin"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg {{ navActive('admin/verifadmin') }}">
                    <ion-icon name="newspaper-outline"></ion-icon>
                    Verifikasi Siswa
                </a>

                <a href="/admin/permoadmin"
                    class="flex items-center gap-3 px-4 py-2 rounded-lg {{ navActive('admin/permoadmin') }}">
                    <ion-icon name="albums-outline"></ion-icon>
                    Permintaan Permohonan
                </a>

            </nav>
        </div>
        <div class="p-4 border-t border-teal-800">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center  justify-center gap-4 bg-red-500 px-3 py-2 rounded-lg hover:bg-red-500 text-left">
                    <ion-icon name="log-out-outline"></ion-icon>
                    Keluar
                </button>
            </form>


            <p class="text-xs text-center mt-5 opacity-70">@Samuhita Psaj 2026</p>
        </div>

</div>