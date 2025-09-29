<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">Dashboard</h2>
           
        </div>
    </x-slot>

    <div class="flex justify-start items-center mb-4">
    <a href="{{ route('mata_kuliah.index') }}" 
       class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-200 ml-auto">
        Mata Kuliah
    </a>
</div>

 <div class="flex justify-center items-center mb-2">
    <h2 class="font-bold text-4xl sm:text-4xl md:text-4xl text-gray-100">
        Daftar Mahasiswa
    </h2>
</div>

    <div class="py-10 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-900 text-white shadow-lg rounded-xl overflow-hidden">
            <div class="p-6">

                {{-- Judul + Tombol Tambah --}}
                <div class="flex justify-between items-center mb-6">
                    <a href="{{ route('mahasiswa.create') }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-5 rounded-lg shadow-md transition-colors duration-200 hover:shadow-lg">
                        + Tambah Mahasiswa
                    </a>
                </div>

                {{-- Alert sukses --}}
                @if (session('success'))
                    <div class="bg-green-800 border border-green-700 text-green-200 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabel --}}
                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full border border-gray-700 divide-y divide-gray-700">
                        <thead class="bg-gray-800 text-gray-300 uppercase text-sm">
                            <tr>
                                <th class="py-3 px-4 text-left">NIM</th>
                                <th class="py-3 px-4 text-left">Nama</th>
                                <th class="py-3 px-4 text-left">Prodi</th>
                                <th class="py-3 px-4 text-left">Angkatan</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($mahasiswa as $mhs)
                                <tr class="hover:bg-gray-800 transition-colors duration-200">
                                    <td class="py-3 px-4">{{ $mhs->nim }}</td>
                                    <td class="py-3 px-4">{{ $mhs->nama }}</td>
                                    <td class="py-3 px-4">{{ $mhs->prodi }}</td>
                                    <td class="py-3 px-4">{{ $mhs->angkatan }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('mahasiswa.show', $mhs->id) }}" 
                                               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-1 px-3 rounded-lg shadow transition-colors duration-200">
                                                View
                                            </a>
                                            <a href="{{ route('mahasiswa.edit', $mhs->id) }}" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-1 px-3 rounded-lg shadow transition-colors duration-200">
                                                Edit
                                            </a>
                                            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-1 px-3 rounded-lg shadow transition-colors duration-200">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
