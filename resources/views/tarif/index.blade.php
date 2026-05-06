<x-app-layout>
@section('content')

<div class="p-4 sm:p-6 relative z-0">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">

        <h1 class="text-xl sm:text-2xl font-semibold text-gray-800">
            Jenis Tarif Pelanggan
        </h1>

        <a href="{{ route('tarif.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm sm:text-base">
            + Tambah
        </a>

    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-xl shadow border overflow-hidden">

        <div class="p-4">

            @if (session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($tarifs->isEmpty())

                <div class="text-center text-gray-500 py-10">
                    <img src="{{ asset('asset/data-kosong.jpg') }}"
                        class="mx-auto w-40 sm:w-64 mb-4">
                    <p>Tidak ada data</p>
                </div>

            @else

            <!-- TABLE WRAPPER -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[700px] text-sm text-gray-700">

                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Jenis Pelanggan</th>
                            <th class="px-4 py-3 text-left">Biaya Beban</th>
                            <th class="px-4 py-3 text-left">Tarif / KWh</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @foreach ($tarifs as $tarif)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-4 py-3">
                                {{ ($tarifs->currentPage() - 1) * $tarifs->perPage() + $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $tarif->Jenis_Plg }}
                            </td>

                            <td class="px-4 py-3">
                                Rp {{ rupiahFormat($tarif->BiayaBeban) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ rupiahFormat($tarif->TarifKWH) }} VA
                            </td>

                            <!-- ACTION -->
                            <td class="px-4 py-3 relative">

                                <button type="button"
                                    class="text-gray-600 hover:text-black"
                                    onclick="toggleDropdown({{ $tarif->id }})">
                                    ⋮
                                </button>

                                <div id="dropdown-{{ $tarif->id }}"
                                    class="hidden absolute right-0 mt-2 w-44 bg-white border rounded-lg shadow-xl z-[99999]">

                                    <a href="{{ route('tarif.edit', $tarif) }}"
                                        class="block px-4 py-2 hover:bg-gray-100">
                                        Edit
                                    </a>

                                    <!-- Optional delete -->
                                    {{-- 
                                    <form action="{{ route('tarif.destroy', $tarif) }}" method="POST"
                                        onsubmit="return confirm('Hapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                            Hapus
                                        </button>
                                    </form>
                                    --}}

                                </div>

                            </td>

                        </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
            @endif

        </div>

        <!-- PAGINATION -->
        <div class="p-4 flex justify-center sm:justify-end">
            {{ $tarifs->links() }}
        </div>

    </div>

</div>

@endsection


<!-- DROPDOWN SCRIPT (SAMA DENGAN TEMPLATE UTAMA) -->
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

document.addEventListener('click', function() {
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
        el.classList.add('hidden');
    });
});
</script>

</x-app-layout>