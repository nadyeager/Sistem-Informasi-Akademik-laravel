<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <div class="flex justify-start items-center mb-4">
       <a href="{{ route('mahasiswa.index') }}" class="bg-red-700 text-white px-3 py-1 rounded hover:bg-gray-600 transition ml-auto">Kembali</a>
    </div>


        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6">
                    <h2 class="font-semibold text-lg text-gray-100 mb-6">Tambah Mahasiswa</h2>

                    <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- NIM --}}
                        <div>
                            <x-input-label for="nim" :value="__('NIM')" class="text-gray-100"/>
                            <x-text-input id="nim" class="block mt-1 w-full bg-gray-700 text-gray-100 border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500"
                                type="text" name="nim" :value="old('nim')" required autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('nim')" class="mt-2 text-red-400" />
                        </div>

                        {{-- Nama --}}
                        <div>
                            <x-input-label for="nama" :value="__('Nama')" class="text-gray-100"/>
                            <x-text-input id="nama" class="block mt-1 w-full bg-gray-700 text-gray-100 border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500"
                                type="text" name="nama" :value="old('nama')" required autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('nama')" class="mt-2 text-red-400" />
                        </div>

                        {{-- Prodi --}}
                        <div>
                            <x-input-label for="prodi" :value="__('Prodi')" class="text-gray-100"/>
                            <x-text-input id="prodi" class="block mt-1 w-full bg-gray-700 text-gray-100 border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500"
                                type="text" name="prodi" :value="old('prodi')" required autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('prodi')" class="mt-2 text-red-400" />
                        </div>

                        {{-- Angkatan --}}
                        <div>
                            <x-input-label for="angkatan" :value="__('Angkatan')" class="text-gray-100"/>
                            <x-text-input id="angkatan" class="block mt-1 w-full bg-gray-700 text-gray-100 border-gray-600 focus:border-blue-500 focus:ring focus:ring-blue-500"
                                type="text" name="angkatan" :value="old('angkatan')" required autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('angkatan')" class="mt-2 text-red-400" />
                        </div>

                        {{-- Tombol Submit --}}
                        <div class="flex justify-end mt-6">
                            <x-primary-button class="bg-blue-500 hover:bg-blue-600 text-white">
                                {{ __('Create') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
