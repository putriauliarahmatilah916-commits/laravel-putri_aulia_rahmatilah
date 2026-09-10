<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Mahasiswa
                        </h3>

                        <a href="{{ route('mahasiswa.create') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Tambah Mahasiswa
                        </a>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full border border-gray-300 text-sm">

                            <thead>
                                <tr class="bg-gray-100">

                                    <th class="border px-2 py-2">No</th>
                                    <th class="border px-2 py-2">NIM</th>
                                    <th class="border px-2 py-2">Nama</th>
                                    <th class="border px-2 py-2">Tempat Lahir</th>
                                    <th class="border px-2 py-2">Tanggal Lahir</th>
                                    <th class="border px-2 py-2">Jenis Kelamin</th>
                                    <th class="border px-2 py-2">Alamat</th>
                                    <th class="border px-2 py-2">Program Studi</th>
                                    <th class="border px-2 py-2">Nomor HP</th>
                                    <th class="border px-2 py-2">Email</th>
                                    <th class="border px-2 py-2 min-w-[250px]">Aksi</th>

                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($mahasiswa as $item)

                                    <tr>

                                        <td class="border px-2 py-2 text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->nim }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->nama_mahasiswa }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->tempat_lahir }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->tanggal_lahir }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->jenis_kelamin }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->alamat }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->program_studi }}
                                        </td>

                                        <td class="border px-2 py-2">
                                            {{ $item->nomor_hp }}
                                        </td>

                                        <td class="border px-2 py-2 break-all">
                                            {{ $item->email }}
                                        </td>

                                        <td class="border px-2 py-2 min-w-[250px]">

                                            <div class="flex gap-2 whitespace-nowrap">

                                                <a href="{{ route('mahasiswa.show', $item->id) }}"
                                                   class="bg-green-500 hover:bg-green-600 text-white text-center px-3 py-1 rounded">
                                                    Detail
                                                </a>

                                                <a href="{{ route('mahasiswa.edit', $item->id) }}"
                                                   class="bg-yellow-500 hover:bg-yellow-600 text-white text-center px-3 py-1 rounded">
                                                    Edit
                                                </a>

                                                <form action="{{ route('mahasiswa.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="11"
                                            class="border px-4 py-6 text-center text-gray-500">
                                            Belum ada data mahasiswa.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>