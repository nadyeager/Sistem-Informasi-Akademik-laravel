<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-100 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-md sm:rounded-lg p-6 text-gray-100">

                <h2 class="text-lg font-semibold mb-4">Halo, {{ $mahasiswa->nama }}</h2>
                
                <div class="mb-6 space-y-1">
                    <p><span class="font-medium">NIM:</span> {{ $mahasiswa->nim }}</p>
                    <p><span class="font-medium">Prodi:</span> {{ $mahasiswa->prodi }}</p>
                    <p><span class="font-medium">Angkatan:</span> {{ $mahasiswa->angkatan }}</p>
                </div>

                <h3 class="text-lg font-semibold mb-2">Daftar Nilai</h3>
                <div class="overflow-x-auto rounded-md">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="py-2 px-4 text-left text-gray-100">Kode</th>
                                <th class="py-2 px-4 text-left text-gray-100">Nama Mata Kuliah</th>
                                <th class="py-2 px-4 text-left text-gray-100">SKS</th>
                                <th class="py-2 px-4 text-left text-gray-100">Nilai</th>
                                <th class="py-2 px-4 text-left text-gray-100">Semester</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach($nilai as $n)
                                <tr class="hover:bg-gray-700">
                                    <td class="py-2 px-4 text-gray-100">{{ $n->mataKuliah->kode ?? '-' }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->mataKuliah->nama ?? '-' }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->mataKuliah->sks ?? '-' }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->nilai }}</td>
                                    <td class="py-2 px-4 text-gray-100">{{ $n->semester }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
