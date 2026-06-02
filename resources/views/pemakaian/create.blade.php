<x-app-layout>
    @section('content')
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">

                <div class="bg-gradient-to-r from-gray-100 to-gray-200 p-5">
                    <h3 class="text-2xl font-semibold text-gray-800">Tambah Pemakaian Listrik</h3>
                </div>

                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <strong class="font-bold">Ups!</strong>
                            <span class="block text-sm">Ada kesalahan saat input data:</span>
                        </div>
                    @endif

                    <form action="{{ route('pemakaian.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <!-- Pelanggan -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Pelanggan</label>
                                <select name="NoKontrol" id="NoKontrol" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="">Pilih Pelanggan</option>
                                    @foreach ($pelanggans as $pelanggan)
                                        <option value="{{ $pelanggan->NoKontrol }}">
                                            {{ $pelanggan->Nama }} - {{ $pelanggan->NoKontrol }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tahun -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Tahun</label>
                                <select name="Tahun" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    @for ($year = date('Y'); $year >= 2020; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Bulan -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Bulan</label>
                                <select name="Bulan" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    @for ($month = 1; $month <= 12; $month++)
                                        <option value="{{ $month }}">
                                            {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <!-- Meter Awal -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Meter Awal</label>
                                <input type="number" id="MeterAwal" name="MeterAwal" readonly
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Meter Akhir -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Meter Akhir</label>
                                <input type="number" id="MeterAkhir" name="MeterAkhir"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Jumlah Pakai -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Jumlah Pakai</label>
                                <input type="number" id="JumlahPakai" name="JumlahPakai" readonly
                                    class="w-full px-4 py-2 border border-gray-300 bg-gray-100 rounded-lg">
                            </div>

                            <!-- Biaya Beban -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Biaya Beban</label>
                                <input type="text" id="BiayaBebanPemakai" name="BiayaBebanPemakai" readonly
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                            <!-- Biaya Pemakaian -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Biaya Pemakaian</label>
                                <input type="text" id="BiayaPemakaian" name="BiayaPemakaian" readonly
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>

                        </div>

                        <!-- Button -->
                        <div class="flex justify-between mt-8">
                            <a href="{{ route('pemakaian.index') }}"
                                class="bg-gray-300 px-4 py-2 rounded-lg">Batal</a>

                            <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const meterAwal = document.getElementById('MeterAwal');
            const meterAkhir = document.getElementById('MeterAkhir');
            const jumlahPakai = document.getElementById('JumlahPakai');

            const biayaBebanInput = document.getElementById('BiayaBebanPemakai');
            const biayaPemakaianInput = document.getElementById('BiayaPemakaian');

            const noKontrol = document.getElementById('NoKontrol');
            const tahun = document.querySelector('select[name="Tahun"]');
            const bulan = document.querySelector('select[name="Bulan"]');

            function formatAngka(value) {
                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function cleanNumber(value) {
                return parseFloat(value.replace(/\./g, '')) || 0;
            }

            function hitung() {
                const awal = parseFloat(meterAwal.value) || 0;
                const akhir = parseFloat(meterAkhir.value) || 0;

                const pakai = akhir - awal;
                jumlahPakai.value = pakai > 0 ? pakai : 0;

                const biayaBeban = cleanNumber(biayaBebanInput.value);
                const total = jumlahPakai.value * biayaBeban;

                biayaPemakaianInput.value = formatAngka(total);
            }

            meterAkhir.addEventListener('input', hitung);

            noKontrol.addEventListener('change', function () {
                fetch(`/get-tarif/${this.value}`)
                    .then(res => res.json())
                    .then(data => {
                        biayaBebanInput.value = formatAngka(data.biaya_beban);
                        hitung();
                    });
            });

            function getMeterAwal() {
                fetch(`/get-meter-awal?NoKontrol=${noKontrol.value}&Tahun=${tahun.value}&Bulan=${bulan.value}`)
                    .then(res => res.json())
                    .then(data => {
                        meterAwal.value = data.meter_akhir;
                        hitung();
                    });
            }

            noKontrol.addEventListener('change', getMeterAwal);
            tahun.addEventListener('change', getMeterAwal);
            bulan.addEventListener('change', getMeterAwal);

        });
    </script>

    @endsection
</x-app-layout>