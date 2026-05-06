<x-app-layout>
  @section('content')

<div class="p-3 sm:p-6 relative z-0">

    <!-- HEADER -->
    <div class="flex flex-col gap-2 mb-5">
        <h1 class="text-lg sm:text-2xl font-semibold text-gray-800">
            Laporan
        </h1>
    </div>

    <!-- FILTER CARD -->
    <div class="bg-white rounded-xl shadow border p-3 sm:p-4 mb-5">

        <form action="{{ route('laporan.list') }}" method="GET"
            class="flex flex-col gap-3">

            <!-- SEARCH -->
            <div class="relative w-full">
                <input type="text"
                    name="no_kontrol"
                    placeholder="Cari No Kontrol..."
                    value="{{ request('no_kontrol') }}"
                    class="w-full pl-4 pr-10 py-3 border rounded-lg
                           text-sm sm:text-base
                           focus:ring-2 focus:ring-blue-500 focus:outline-none">

                <svg class="w-5 h-5 text-gray-400 absolute right-3 top-1/2 -translate-y-1/2"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-width="2"
                        d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </div>

            <!-- FILTER GRID (RESPONSIVE) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                <select name="bulan"
                    class="w-full px-3 py-3 border rounded-lg text-sm sm:text-base">
                    <option value="">Bulan</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                    @endfor
                </select>

                <select name="tahun"
                    class="w-full px-3 py-3 border rounded-lg text-sm sm:text-base">
                    <option value="">Tahun</option>
                    @for ($year = now()->year; $year >= 2020; $year--)
                        <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>

                <select name="status"
                    class="w-full px-3 py-3 border rounded-lg text-sm sm:text-base">
                    <option value="">Status</option>
                    <option value="Lunas" {{ request('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="Belum Bayar" {{ request('status') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                </select>

            </div>

            <!-- BUTTONS -->
            <div class="flex flex-col sm:flex-row gap-3 pt-1">

                <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg text-sm sm:text-base transition">
                    Filter
                </button>

                <a href="{{ route('laporan.exportpdf', [
                        'bulan' => request('bulan'),
                        'tahun' => request('tahun'),
                        'status' => request('status')
                    ]) }}"
                    target="_blank"
                    class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg text-center text-sm sm:text-base transition">
                    Export PDF
                </a>

            </div>

        </form>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-xl shadow border overflow-hidden">

        @if ($pemakaians->isEmpty())

            <div class="text-center text-gray-500 p-6 sm:p-10">
                <img src="{{ asset('asset/data-kosong.jpg') }}"
                    class="mx-auto w-32 sm:w-64 mb-4">
                <p class="text-sm sm:text-base">Tidak ada data</p>
            </div>

        @else

        <div class="overflow-x-auto">

            <table class="w-full min-w-[800px] text-xs sm:text-sm text-gray-700">

                <thead class="bg-gray-50 text-[10px] sm:text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-3 py-3 text-left">No</th>
                        <th class="px-3 py-3 text-left">Tahun</th>
                        <th class="px-3 py-3 text-left">Bulan</th>
                        <th class="px-3 py-3 text-left">No Kontrol</th>
                        <th class="px-3 py-3 text-left">Pakai</th>
                        <th class="px-3 py-3 text-left">Beban</th>
                        <th class="px-3 py-3 text-left">Pemakaian</th>
                        <th class="px-3 py-3 text-left">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @foreach ($pemakaians as $pemakaian)
                    <tr class="hover:bg-gray-50">

                        <td class="px-3 py-3">{{ $loop->iteration }}</td>
                        <td class="px-3 py-3">{{ $pemakaian->Tahun }}</td>
                        <td class="px-3 py-3">
                            {{ \Carbon\Carbon::createFromFormat('m', $pemakaian->Bulan)->translatedFormat('F') }}
                        </td>
                        <td class="px-3 py-3 font-medium">{{ $pemakaian->NoKontrol }}</td>
                        <td class="px-3 py-3">{{ $pemakaian->JumlahPakai }}</td>
                        <td class="px-3 py-3">Rp {{ rupiahFormat($pemakaian->BiayaBebanPemakai) }}</td>
                        <td class="px-3 py-3">Rp {{ rupiahFormat($pemakaian->BiayaPemakaian) }}</td>

                        <td class="px-3 py-3">
                            @if ($pemakaian->Status == 'Lunas')
                                <span class="px-2 py-1 text-[10px] sm:text-xs bg-green-100 text-green-700 rounded-full">
                                    Lunas
                                </span>
                            @else
                                <span class="px-2 py-1 text-[10px] sm:text-xs bg-red-100 text-red-700 rounded-full">
                                    Belum
                                </span>
                            @endif
                        </td>

                    </tr>
                    @endforeach

                </tbody>
            </table>

        </div>
        @endif

        <div class="p-3 sm:p-4 flex justify-center sm:justify-end">
            {{ $pemakaians->links() }}
        </div>

    </div>
</div>

@endsection
    <script src="https://kit.fontawesome.com/YOUR_KIT_CODE.js" crossorigin="anonymous"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dropdownButtons = document.querySelectorAll('[data-dropdown-id]');
            const searchInput = document.querySelector('input[name="no_kontrol"]');


            dropdownButtons.forEach(button => {
                button.addEventListener('click', function(event) {
                    event.stopPropagation();
                    const targetDropdownId = this.getAttribute('data-dropdown-id');
                    const targetDropdown = document.getElementById(targetDropdownId);

                    document.querySelectorAll('[id^="dropdown-"]').forEach(dropdown => {
                        if (dropdown.id !== targetDropdownId) {
                            dropdown.classList.add('hidden');
                        }
                    });

                    targetDropdown.classList.toggle('hidden');
                });
            });

            document.addEventListener('click', function() {
                document.querySelectorAll('[id^="dropdown-"]').forEach(dropdown => {
                    dropdown.classList.add('hidden');
                });
            });
            searchInput.addEventListener("input", function() {
                if (this.value === "") {
                    window.location.href = "{{ route('laporan.list') }}"; // Reload ke halaman awal
                }
            });
        });
    </script>
</x-app-layout>