<x-app-layout>
    @section('content')

    <!-- GLOBAL WRAPPER -->
    <div class="p-6 relative z-0">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

            <h1 class="text-2xl font-semibold text-gray-800">
                Daftar Pelanggan
            </h1>

            <a href="{{ route('pelanggan.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                + Tambah Pelanggan
            </a>

        </div>

        <!-- TABLE WRAPPER -->
        <div class="bg-white rounded-xl shadow border overflow-visible relative z-0">

            @if (session('success'))
                <div class="p-4 text-green-700 bg-green-100 border-b">
                    {{ session('success') }}
                </div>
            @endif

            @if ($pelanggans->isEmpty())

                <div class="p-6 text-center text-gray-500">
                    <img src="{{ asset('asset/data-kosong.jpg') }}"
                         class="mx-auto w-64">
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-gray-700">

                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3 text-left">No Kontrol</th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Alamat</th>
                                <th class="px-4 py-3 text-left">Telepon</th>
                                <th class="px-4 py-3 text-left">Jenis</th>
                                <th class="px-4 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            @foreach ($pelanggans as $pelanggan)
                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3 font-medium">
                                    {{ $pelanggan->NoKontrol }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $pelanggan->Nama }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $pelanggan->Alamat }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $pelanggan->Telepon }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $pelanggan->tarif->Jenis_Plg ?? '-' }}
                                </td>

                                <!-- ACTION -->
                                <td class="px-4 py-3 relative">

                                    <button type="button"
                                        class="text-gray-600 hover:text-black"
                                        onclick="toggleDropdown({{ $pelanggan->NoKontrol }})">
                                        ⋮
                                    </button>

                                    <div id="dropdown-{{ $pelanggan->NoKontrol }}"
                                        class="hidden absolute right-0 mt-2 w-44 bg-white border rounded-lg shadow-xl z-[99999]">

                                        <a href="{{ route('pelanggan.edit', $pelanggan->NoKontrol) }}"
                                           class="block px-4 py-2 hover:bg-gray-100">
                                            Edit
                                        </a>

                                        <form action="{{ route('pelanggan.destroy', $pelanggan->NoKontrol) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus data?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

    <!-- JS DROPDOWN -->
    <script>
        function toggleDropdown(id) {
            event.stopPropagation();

            document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
                if (el.id !== 'dropdown-' + id) {
                    el.classList.add('hidden');
                }
            });

            document.getElementById('dropdown-' + id).classList.toggle('hidden');
        }

        document.addEventListener('click', function () {
            document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
                el.classList.add('hidden');
            });
        });
    </script>

    @endsection
</x-app-layout>