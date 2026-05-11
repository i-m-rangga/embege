{{-- 
    Layout lama — sudah diganti dengan <x-app-layout>.
    File ini tetap ada untuk backward compatibility.
    Gunakan <x-app-layout> untuk semua view baru.
--}}
<x-app-layout>
    <x-slot:head>
        @yield('head')
    </x-slot:head>

    @yield('content')
</x-app-layout>