<x-app-layout>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #struk, #struk * {
            visibility: visible;
        }

        #struk {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 300px;
            font-size: 11px;
            font-family: monospace;
        }
    }
</style>

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-md rounded p-6">

            <h2 class="text-2xl font-bold mb-4">
                Pembayaran - No Kontrol: {{ $no_kontrol }}
            </h2>

            @if ($tagihan->isEmpty())
                <p class="text-gray-500">Tidak ada tagihan untuk dibayar.</p>
            @else

                @php
                    $totalTagihan = $tagihan->sum(function($t) {
                        return (float)$t->BiayaPemakaian + (float)$t->BiayaBebanPemakai;
                    });
                @endphp

                <form action="{{ route('pembayaran.bayar') }}" method="POST" id="form-bayar">
                    @csrf
                    <input type="hidden" name="no_kontrol" value="{{ $no_kontrol }}">

                    {{-- TABLE --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 rounded-lg text-sm">
                            <thead class="bg-gray-800 text-white">
                                <tr>
                                    <th class="px-4 py-3 text-left">Tahun</th>
                                    <th class="px-4 py-3 text-left">Bulan</th>
                                    <th class="px-4 py-3 text-right">Jumlah Pakai</th>
                                    <th class="px-4 py-3 text-right">Total Biaya</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($tagihan as $t)
                                    <tr class="hover:bg-gray-50 even:bg-gray-50">
                                        <td class="px-4 py-3">{{ $t->Tahun }}</td>

                                        <td class="px-4 py-3">
                                            {{ \Carbon\Carbon::createFromFormat('m', $t->Bulan)->translatedFormat('F') }}
                                        </td>

                                        <td class="px-4 py-3 text-right">
                                            {{ $t->JumlahPakai }} kWh
                                        </td>

                                        <td class="px-4 py-3 text-right font-medium">
                                            Rp {{ number_format((float)$t->BiayaPemakaian + (float)$t->BiayaBebanPemakai, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- TOTAL --}}
                    <div class="mt-4">
                        <label class="block font-medium mb-1">Total Tagihan</label>
                        <input type="text" readonly
                            value="Rp {{ number_format((float)$totalTagihan, 0, ',', '.') }}"
                            class="w-full bg-gray-100 border border-gray-300 rounded px-4 py-2">
                    </div>

                    {{-- BAYAR --}}
                    <div class="mt-4">
                        <label class="block font-medium mb-1">Jumlah Dibayar</label>
                        <input type="number" name="jumlah_bayar" id="jumlah_bayar"
                            class="w-full border border-gray-300 rounded px-4 py-2" required>
                    </div>

                    {{-- KEMBALIAN --}}
                    <div class="mt-4 mb-6">
                        <label class="block font-medium mb-1">Kembalian</label>
                        <input type="text" id="kembalian" readonly
                            class="w-full bg-gray-100 border border-gray-300 rounded px-4 py-2">
                    </div>

                    <button type="button" id="btn-bayar"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                        Bayar
                    </button>
                </form>

                {{-- STRUK (THERMAL STYLE) --}}
                <div id="struk" class="hidden bg-white p-4 mt-8 text-xs">

                    <div class="text-center mb-2">
                        <p class="font-bold text-sm">STRUK PEMBAYARAN</p>
                        <p>Listrik Pascabayar</p>
                    </div>

                    <hr class="border-dashed my-2">

                    <p>No Kontrol : {{ $no_kontrol }}</p>
                    <p>Tanggal    : <span id="tanggal-struk"></span></p>

                    <hr class="border-dashed my-2">

                    <table class="w-full text-xs">
                        <thead>
                            <tr>
                                <th class="text-left">Bulan</th>
                                <th class="text-right">Pakai</th>
                                <th class="text-right">Biaya</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tagihan as $t)
                                <tr>
                                    <td>
                                        {{ \Carbon\Carbon::createFromFormat('m', $t->Bulan)->translatedFormat('F') }}
                                    </td>
                                    <td class="text-right">
                                        {{ $t->JumlahPakai }} kWh
                                    </td>
                                    <td class="text-right">
                                        Rp {{ number_format((float)$t->BiayaPemakaian + (float)$t->BiayaBebanPemakai, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <hr class="border-dashed my-2">

                    <div class="space-y-1">
                        <div class="flex justify-between">
                            <span>Total</span>
                            <span>Rp {{ number_format((float)$totalTagihan, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Dibayar</span>
                            <span id="dibayar-struk"></span>
                        </div>

                        <div class="flex justify-between">
                            <span>Kembalian</span>
                            <span id="kembalian-struk"></span>
                        </div>
                    </div>

                    <hr class="border-dashed my-2">

                    <div class="text-center mt-2">
                        <p>Terima kasih 🙏</p>
                        <p class="text-[10px]">Transaksi berhasil</p>
                    </div>
                </div>

                {{-- SCRIPT --}}
                <script>
                    const jumlahBayar = document.getElementById('jumlah_bayar');
                    const kembalian = document.getElementById('kembalian');
                    const total = {{ $totalTagihan }};
                    const btnBayar = document.getElementById('btn-bayar');

                    jumlahBayar.addEventListener('input', function () {
                        const bayar = parseInt(this.value || 0);
                        const kembali = bayar - total;

                        kembalian.value = kembali >= 0
                            ? 'Rp ' + kembali.toLocaleString('id-ID')
                            : 'Rp 0';
                    });

                    btnBayar.addEventListener('click', function (e) {
                        e.preventDefault();

                        const bayar = parseInt(jumlahBayar.value || 0);
                        const kembali = bayar - total;

                        if (isNaN(bayar) || bayar < total) {
                            alert("Jumlah bayar kurang dari total tagihan.");
                            return;
                        }

                        document.getElementById('tanggal-struk').textContent =
                            new Date().toLocaleDateString('id-ID');

                        document.getElementById('dibayar-struk').textContent =
                            'Rp ' + bayar.toLocaleString('id-ID');

                        document.getElementById('kembalian-struk').textContent =
                            'Rp ' + kembali.toLocaleString('id-ID');

                        document.getElementById('struk').classList.remove('hidden');

                        window.print();

                        document.getElementById('form-bayar').submit();
                    });
                </script>

            @endif
        </div>
    </div>
</div>
@endsection

</x-app-layout>