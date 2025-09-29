<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                Dashboard
            </h2>
           
        </div>
    </x-slot>

 <div class="flex justify-start items-center mb-4">
     <a href="{{ route('mahasiswa.index') }}" 
               class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200 ml-auto">
                Mahasiswa
            </a>
</div>

<div class="flex justify-center items-center mb-2">
    <h2 class="font-bold text-4xl sm:text-4xl md:text-4xl text-gray-100">
        Daftar Mata Kuliah
    </h2>
</div>


    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 text-gray-100 shadow-lg rounded-xl overflow-hidden">
            
            {{-- Container padding --}}
            <div class="p-6 space-y-6">

                {{-- Judul + Tombol Tambah --}}
                <div class="flex justify-between items-center">
                    <a href="{{ route('mata_kuliah.create') }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200">
                        + Tambah Mata Kuliah
                    </a>
                </div>

                                @if (session('success'))
                    <div class="bg-green-800 border border-green-700 text-green-200 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabel --}}
                <div class="overflow-x-auto rounded-lg border border-gray-700">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800 text-gray-300 uppercase text-sm">
                            <tr>
                                <th class="py-3 px-4 text-left">Kode</th>
                                <th class="py-3 px-4 text-left">Nama</th>
                                <th class="py-3 px-4 text-left">SKS</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($mata_kuliah as $mk)
                                <tr class="hover:bg-gray-700 transition-colors duration-200">
                                    <td class="py-3 px-4">{{ $mk->kode }}</td>
                                    <td class="py-3 px-4">{{ $mk->nama }}</td>
                                    <td class="py-3 px-4">{{ $mk->sks }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('mata_kuliah.show', $mk->id) }}" 
                                               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-1 px-2 rounded-lg shadow transition-colors duration-200">
                                                View
                                            </a>
                                            <a href="{{ route('mata_kuliah.edit', $mk->id) }}" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-1 px-2 rounded-lg shadow transition-colors duration-200">
                                                Edit
                                            </a>
                                            <form action="{{ route('mata_kuliah.destroy', $mk->id) }}" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-1 px-2 rounded-lg shadow transition-colors duration-200">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>    
                    </table>
                </div> <!-- end tabel container -->

            </div> <!-- end p-6 -->

        </div> <!-- end card -->
    </div> <!-- end container -->
</x-app-layout>
