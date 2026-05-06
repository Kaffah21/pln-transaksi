<x-app-layout>
@section('content')

<div class="p-4 sm:p-6 relative z-0">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">

        <h1 class="text-xl sm:text-2xl font-semibold text-gray-800">
            Daftar Petugas
        </h1>

        <a href="{{ route('admin.petugas.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm sm:text-base">
            + Tambah
        </a>

    </div>

    <!-- CONTAINER -->
    <div class="bg-white rounded-xl shadow border overflow-hidden">

        <div class="p-4">

            @if (session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($users->isEmpty())

                <div class="text-center text-gray-500 py-10">
                    Data kosong
                </div>

            @else

            <!-- ================= MOBILE CARD ================= -->
            <div class="grid gap-4 sm:hidden">

                @foreach ($users as $petugas)
                <div class="border rounded-xl p-4 shadow-sm bg-white">

                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $petugas->name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $petugas->email }}
                            </p>
                        </div>

                        <button onclick="toggleDropdown(event, {{ $petugas->id }})"
                            class="text-xl text-gray-600">
                            ⋮
                        </button>
                    </div>

                    <div class="flex justify-between mt-2 items-center">
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                            {{ $petugas->role }}
                        </span>

                        <span class="text-xs text-gray-400">
                            #{{ $loop->iteration }}
                        </span>
                    </div>

                    <!-- DROPDOWN MOBILE -->
                    <div id="dropdown-{{ $petugas->id }}"
                        data-dropdown
                        class="hidden fixed right-4 mt-2 w-44 bg-white border rounded-lg shadow-xl z-[99999]">

                        <a href="{{ route('admin.petugas.edit', $petugas->id) }}"
                            class="block px-4 py-2 hover:bg-gray-100">
                            Edit
                        </a>

                        <form action="{{ route('admin.petugas.destroy', $petugas->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')

                            <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>
                @endforeach

            </div>

            <!-- ================= DESKTOP TABLE ================= -->
            <div class="hidden sm:block overflow-x-auto">

                <table class="w-full text-sm text-gray-700">

                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Role</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @foreach ($users as $petugas)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-4 py-3">
                                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $petugas->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $petugas->email }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                    {{ $petugas->role }}
                                </span>
                            </td>

                            <td class="px-4 py-3 relative">

                              <button
    onclick="toggleDropdown(event, {{ $petugas->id }}, this)"
    class="text-gray-600 hover:text-black">
    ⋮
</button>

                                <!-- DROPDOWN DESKTOP -->
                                <div id="dropdown-{{ $petugas->id }}"
                                    data-dropdown
                                    class="hidden fixed right-6 mt-2 w-44 bg-white border rounded-lg shadow-xl z-[99999]">

                                    <a href="{{ route('admin.petugas.edit', $petugas->id) }}"
                                        class="block px-4 py-2 hover:bg-gray-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.petugas.destroy', $petugas->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus?')">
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

        <!-- PAGINATION -->
        <div class="p-4 flex justify-center sm:justify-end">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection


<!-- ================= DROPDOWN SCRIPT FIX TOTAL ================= -->
<script>
let activeDropdown = null;

function toggleDropdown(event, id, button) {
    event.stopPropagation();

    // tutup semua dropdown
    document.querySelectorAll('.dropdown-floating').forEach(el => {
        el.remove();
    });

    const rect = button.getBoundingClientRect();

    const dropdown = document.createElement('div');
    dropdown.className = 'dropdown-floating fixed w-44 bg-white border rounded-lg shadow-xl z-[99999]';

    dropdown.style.top = (rect.bottom + window.scrollY) + 'px';
    dropdown.style.left = (rect.right - 176) + 'px'; // 176 = width dropdown

    dropdown.innerHTML = `
        <a href="/admin/petugas/${id}/edit"
           class="block px-4 py-2 hover:bg-gray-100">
           Edit
        </a>

        <form method="POST" action="/admin/petugas/${id}" onsubmit="return confirm('Yakin ingin menghapus?')">
            @csrf
            @method('DELETE')
            <button class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                Hapus
            </button>
        </form>
    `;

    document.body.appendChild(dropdown);

    activeDropdown = dropdown;
}

// klik luar → tutup
document.addEventListener('click', function () {
    document.querySelectorAll('.dropdown-floating').forEach(el => el.remove());
});
</script>

</x-app-layout>