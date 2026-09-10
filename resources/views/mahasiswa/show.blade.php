<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <h3 class="text-lg font-semibold text-gray-800 mb-6">
                        Data Mahasiswa
                    </h3>

                    <div class="space-y-4">

                        <div>
                            <span class="font-semibold">NIM:</span>
                            {{ $mahasiswa->nim }}
                        </div>

                        <div>
                            <span class="font-semibold">Nama Mahasiswa:</span>
                            {{ $mahasiswa->nama_mahasiswa }}
                        </div>

                        <div>
                            <span class="font-semibold">Tempat Lahir:</span>
                            {{ $mahasiswa->tempat_lahir }}
                        </div>

                        <div>
                            <span class="font-semibold">Tanggal Lahir:</span>
                            {{ $mahasiswa->tanggal_lahir }}
                        </div>

                        <div>
                            <span class="font-semibold">Jenis Kelamin:</span>
                            {{ $mahasiswa->jenis_kelamin }}
                        </div>

                        <div>
                            <span class="font-semibold">Alamat:</span>
                            {{ $mahasiswa->alamat }}
                        </div>

                        <div>
                            <span class="font-semibold">Program Studi:</span>
                            {{ $mahasiswa->program_studi }}
                        </div>

                        <div>
                            <span class="font-semibold">Nomor HP:</span>
                            {{ $mahasiswa->nomor_hp }}
                        </div>

                        <div>
                            <span class="font-semibold">Email:</span>
                            {{ $mahasiswa->email }}
                        </div>

                    </div>

                    <div class="flex gap-3 mt-6">

                        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>

                        <a href="{{ route('mahasiswa.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>