<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

      <div class="flex justify-start items-center mb-4">
       <a href="{{ route('mata_kuliah.index') }}" class="bg-red-700 text-white px-3 py-1 rounded hover:bg-gray-600 transition ml-auto">Kembali</a>
    </div>


    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-900 text-gray-100 shadow-lg sm:rounded-lg overflow-hidden">
                <div class="p-6 space-y-6">
                    <h2 class="font-semibold text-lg mb-2">Tambah Mata Kuliah</h2>

                    <form action="{{ route('mata_kuliah.store') }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Kode --}}
                        <div>
                            <x-input-label for="kode" :value="__('Kode')" class="text-gray-200"/>
                            <x-text-input id="kode" 
                                          class="block mt-1 w-full bg-gray-800 text-gray-100 border-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-500/50 rounded-md"
                                          type="text" 
                                          name="kode" 
                                          :value="old('kode')" 
                                          required 
                                          autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('kode')" class="mt-2 text-red-400" />
                        </div>

                        {{-- Nama --}}
                        <div>
                            <x-input-label for="nama" :value="__('Nama')" class="text-gray-200"/>
                            <x-text-input id="nama" 
                                          class="block mt-1 w-full bg-gray-800 text-gray-100 border-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-500/50 rounded-md"
                                          type="text" 
                                          name="nama" 
                                          :value="old('nama')" 
                                          required 
                                          autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('nama')" class="mt-2 text-red-400" />
                        </div>

                        {{-- SKS --}}
                        <div>
                            <x-input-label for="sks" :value="__('SKS')" class="text-gray-200"/>
                            <x-text-input id="sks" 
                                          class="block mt-1 w-full bg-gray-800 text-gray-100 border-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-500/50 rounded-md"
                                          type="number" 
                                          name="sks" 
                                          :value="old('sks')" 
                                          required 
                                          autofocus autocomplete="off" />
                            <x-input-error :messages="$errors->get('sks')" class="mt-2 text-red-400" />
                        </div>

                        {{-- Tombol Create --}}
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition-colors duration-200">
                                {{ __('Create') }}
                            </x-primary-button>  
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
