<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">
                {{ __('Dashboard') }}
            </h2>
    </x-slot>

  <div class="flex justify-start items-center mb-4">
       <a href="{{ route('mahasiswa.index') }}" class="bg-red-700 text-white px-3 py-1 rounded hover:bg-gray-600 transition ml-auto">Kembali</a>
    </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Card --}}
            <div class="bg-gray-800 overflow-hidden shadow-md sm:rounded-lg p-6">
                
                {{-- Detail Mahasiswa --}}
                <h2 class="font-semibold text-lg text-gray-100 mb-4">Detail Mahasiswa</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-700 divide-y divide-gray-700">
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            <tr class="hover:bg-gray-700">
                                <td class="py-3 px-4 font-medium text-gray-300">NIM</td>
                                <td class="py-3 px-4 text-gray-100">{{ $mahasiswa->nim }}</td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="py-3 px-4 font-medium text-gray-300">Nama</td>
                                <td class="py-3 px-4 text-gray-100">{{ $mahasiswa->nama }}</td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="py-3 px-4 font-medium text-gray-300">Prodi</td>
                                <td class="py-3 px-4 text-gray-100">{{ $mahasiswa->prodi }}</td>
                            </tr>
                            <tr class="hover:bg-gray-700">
                                <td class="py-3 px-4 font-medium text-gray-300">Angkatan</td>
                                <td class="py-3 px-4 text-gray-100">{{ $mahasiswa->angkatan }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Form Tambah Nilai --}}
                <h3 class="font-semibold text-lg mt-6 mb-2 text-gray-100">Tambah Nilai</h3>
                <form action="{{ route('nilai.store') }}" method="POST" class="mt-2 space-y-3">
                    @csrf
                    <input type="hidden" name="mahasiswa_id" value="{{ $mahasiswa->id }}">

                    <div>
                        <label class="block text-gray-300">Mata Kuliah</label>
                        <select name="mata_kuliah_id" required class="border rounded px-3 py-2 w-full bg-gray-700 text-gray-100 focus:ring focus:ring-blue-500">
                            @foreach($mata_kuliah as $mk)
                                <option value="{{ $mk->id }}">{{ $mk->kode }} - {{ $mk->nama }} - {{ $mk->sks }} SKS</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-300">Nilai</label>
                        <select name="nilai" required class="border rounded px-3 py-2 w-full bg-gray-700 text-gray-100 focus:ring focus:ring-blue-500">
                            <option value="A">A</option>
                            <option value="B+">B+</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-300">Semester</label>
                        <select name="semester" required class="border rounded px-3 py-2 w-full bg-gray-700 text-gray-100 focus:ring focus:ring-blue-500">
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                        Simpan
                    </button>
                </form>

                {{-- Daftar Nilai --}}
                <h3 class="font-semibold text-lg mt-8 mb-2 text-gray-100">Daftar Nilai</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-700 divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left text-gray-300">Kode</th>
                                <th class="py-3 px-4 text-left text-gray-300">Nama</th>
                                <th class="py-3 px-4 text-left text-gray-300">SKS</th>
                                <th class="py-3 px-4 text-left text-gray-300">Nilai</th>
                                <th class="py-3 px-4 text-left text-gray-300">Semester</th>
                                <th class="py-3 px-4 text-left text-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            @foreach ($mahasiswa->nilai as $n)
                                <tr class="hover:bg-gray-700">
                                    <td class="py-2 px-4 text-gray-100">{{ $n->mataKuliah->kode }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->mataKuliah->nama }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->mataKuliah->sks }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->nilai }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->semester }}</td>
                                  <td class="py-2 px-4 text-gray-100">
    <form action="{{ route('nilai.destroy', $n->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus nilai ini?')">
        @csrf
        @method('DELETE')
       <button class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-sm">Hapus</button>
    </form>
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
