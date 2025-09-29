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
                <div class="p-6 space-y-4">
                    <h2 class="font-semibold text-lg mb-2">Detail Mata Kuliah</h2>
                    
                    <table class="min-w-full border border-gray-700 divide-y divide-gray-700">
                        <tbody class="divide-y divide-gray-700">
                            <tr class="hover:bg-gray-800 transition-colors duration-200">
                                <td class="py-2 px-4 font-bold text-gray-200">Nama Mata Kuliah</td>
                                <td class="py-2 px-4">{{ $mata_kuliah->nama }}</td>
                            </tr>
                            <tr class="hover:bg-gray-800 transition-colors duration-200">
                                <td class="py-2 px-4 font-bold text-gray-200">Kode Mata Kuliah</td>
                                <td class="py-2 px-4">{{ $mata_kuliah->kode }}</td>
                            </tr>
                            <tr class="hover:bg-gray-800 transition-colors duration-200">
                                <td class="py-2 px-4 font-bold text-gray-200">SKS</td>
                                <td class="py-2 px-4">{{ $mata_kuliah->sks }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>  
            </div>
        </div>
    </div>
</x-app-layout>
