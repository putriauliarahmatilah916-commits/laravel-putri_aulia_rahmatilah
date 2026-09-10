<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                NIM
                            </label>
                            <input type="text"
                                   name="nim"
                                   value="{{ old('nim', $mahasiswa->nim) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Nama Mahasiswa
                            </label>
                            <input type="text"
                                   name="nama_mahasiswa"
                                   value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Tempat Lahir
                            </label>
                            <input type="text"
                                   name="tempat_lahir"
                                   value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Tanggal Lahir
                            </label>
                            <input type="date"
                                   name="tanggal_lahir"
                                   value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    required>

                                <option value="">-- Pilih Jenis Kelamin --</option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Alamat
                            </label>

                            <textarea name="alamat"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                      rows="3"
                                      required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Program Studi
                            </label>

                            <input type="text"
                                   name="program_studi"
                                   value="{{ old('program_studi', $mahasiswa->program_studi) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">
                                Nomor HP
                            </label>

                            <input type="text"
                                   name="nomor_hp"
                                   value="{{ old('nomor_hp', $mahasiswa->nomor_hp) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="mb-6">
                            <label class="block font-medium text-sm text-gray-700">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $mahasiswa->email) }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div class="flex gap-3">

                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update
                            </button>

                            <a href="{{ route('mahasiswa.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>

