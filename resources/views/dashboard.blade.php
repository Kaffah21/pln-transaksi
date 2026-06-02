<x-app-layout>

    @section('content')

    <div class="p-4 sm:p-6">

        <!-- CONTAINER -->
        <div class="max-w-7xl mx-auto">

            <!-- CARD WRAPPER -->
            <div class="bg-white shadow-sm rounded-xl">

                <div class="p-4 sm:p-6">

                    <!-- TITLE -->
                    <h1 class="text-lg sm:text-xl font-semibold text-gray-800 mb-5">
                        Dashboard
                    </h1>

                    <!-- STATS GRID -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

                        <!-- CARD 1 -->
                        <div class="p-4 sm:p-5 bg-white border rounded-xl shadow hover:bg-blue-50 transition">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-users text-xl sm:text-2xl text-blue-600"></i>
                            </div>
                            <h2 class="text-sm sm:text-base text-gray-600">Pelanggan</h2>
                            <p class="text-xl sm:text-2xl font-bold text-blue-600">
                                {{ $totalPelanggans }}
                            </p>
                        </div>

                        <!-- CARD 2 -->
                        <div class="p-4 sm:p-5 bg-white border rounded-xl shadow hover:bg-yellow-50 transition">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-plug text-xl sm:text-2xl text-yellow-500"></i>
                            </div>
                            <h2 class="text-sm sm:text-base text-gray-600">Total Pemakaian</h2>
                            <p class="text-xl sm:text-2xl font-bold text-yellow-500">
                                {{ number_format($totalPemakaian, 0, ',', '.') }} KWh
                            </p>
                        </div>

                        <!-- CARD 3 -->
                        <div class="p-4 sm:p-5 bg-white border rounded-xl shadow hover:bg-green-50 transition">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-money-bill-wave text-xl sm:text-2xl text-green-600"></i>
                            </div>
                            <h2 class="text-sm sm:text-base text-gray-600">Lunas</h2>
                            <p class="text-xl sm:text-2xl font-bold text-green-600">
                                {{ $lunas }}
                            </p>
                        </div>

                        <!-- CARD 4 -->
                        <div class="p-4 sm:p-5 bg-white border rounded-xl shadow hover:bg-red-50 transition">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-exclamation-triangle text-xl sm:text-2xl text-red-600"></i>
                            </div>
                            <h2 class="text-sm sm:text-base text-gray-600">Belum Dibayar</h2>
                            <p class="text-xl sm:text-2xl font-bold text-red-600">
                                {{ $belumBayar }}
                            </p>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    @endsection


    <script>
        const ctx = document.getElementById('usageChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Pemakaian (KWh)',
                    data: [2000, 2500, 3000, 2800, 3200, 3500],
                    borderColor: 'blue',
                    borderWidth: 2,
                    fill: false
                }]
            }
        });
    </script>
</x-app-layout>