<x-app-layout>
    @section('content')

    <!-- GLOBAL WRAPPER (FIX STACKING CONTEXT) -->
    <div class="p-6 relative z-0">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

            <h1 class="text-2xl font-semibold text-gray-800">
                Daftar Pemakaian
            </h1>

            <div class="flex flex-col sm:flex-row gap-3">

                <!-- SEARCH (NO STACKING ISSUE) -->
                <form action="{{ route('pemakaian.index') }}" method="GET">
                    <div class="relative">
                        <input type="text"
                            name="no_kontrol"
                            placeholder="Cari No Kontrol..."
                            value="{{ request('no_kontrol') }}"
                            class="w-full sm:w-64 pl-4 pr-10 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">

                        <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z"/>
                        </svg>
                    </div>
                </form>

                <a href="{{ route('pemakaian.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    + Tambah
                </a>

            </div>
        </div>

        <!-- TABLE WRAPPER -->
        <div class="bg-white rounded-xl shadow border overflow-visible relative z-0">

            <table class="w-full text-sm text-gray-700">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Tahun</th>
                        <th class="px-4 py-3 text-left">Bulan</th>
                        <th class="px-4 py-3 text-left">No Kontrol</th>
                        <th class="px-4 py-3 text-left">Pakai</th>
                        <th class="px-4 py-3 text-left">Beban</th>
                        <th class="px-4 py-3 text-left">Pemakaian</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @foreach ($pemakaians as $pemakaian)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $pemakaian->Tahun }}</td>
                        <td class="px-4 py-3">
                            {{ \Carbon\Carbon::createFromFormat('m', $pemakaian->Bulan)->translatedFormat('F') }}
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $pemakaian->NoKontrol }}</td>

                        <td class="px-4 py-3">{{ $pemakaian->JumlahPakai }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pemakaian->BiayaBebanPemakai,0,',','.') }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pemakaian->BiayaPemakaian,0,',','.') }}</td>

                        <td class="px-4 py-3">
                            @if ($pemakaian->Status == 'Lunas')
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                    Lunas
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                    Belum
                                </span>
                            @endif
                        </td>

                        <!-- ACTION (FIXED LAYER TOTAL) -->
                        <td class="px-4 py-3 relative">

                            <button type="button"
                                class="text-gray-600 hover:text-black"
                                onclick="toggleDropdown({{ $pemakaian->id }})">
                                ⋮
                            </button>

                            <div id="dropdown-{{ $pemakaian->id }}"
                                class="hidden absolute right-0 mt-2 w-44 bg-white border rounded-lg shadow-xl z-[99999]">

                                @if ($pemakaian->Status != 'Lunas')
                                    <a href="{{ route('pemakaian.edit', $pemakaian) }}"
                                       class="block px-4 py-2 hover:bg-gray-100">
                                        Edit
                                    </a>
                                @endif

                                <form action="{{ route('pemakaian.destroy', $pemakaian) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus data?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                        Hapus
                                    </button>
                                </form>

                                @if ($pemakaian->Status != 'Lunas')
                                    <a href="{{ route('pembayaran', ['no_kontrol' => $pemakaian->NoKontrol]) }}"
                                       class="block px-4 py-2 text-green-600 hover:bg-gray-100">
                                        Bayar
                                    </a>
                                @endif

                            </div>
                        </td>

                    </tr>
                    @endforeach

                </tbody>
            </table>

            <div class="p-4">
                {{ $pemakaians->links() }}
            </div>

        </div>
    </div>

    <!-- JS FIX -->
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