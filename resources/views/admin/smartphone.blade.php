@extends('layouts.admin')

@section('title', 'Manajemen Smartphone')
@section('header_title', 'Manajemen Smartphone')
@section('header_subtitle', 'Kelola data alternatif smartphone')

@section('content')

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-5 rounded-lg bg-emerald-50 p-4 text-emerald-700 border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 rounded-lg bg-red-50 p-4 text-red-700 border border-red-200">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 p-4 text-red-700 border border-red-200">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Alternatif Smartphone</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola informasi dan spesifikasi smartphone.</p>
        </div>
        <button type="button" onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold text-sm transition">
            + Tambah Smartphone
        </button>
    </div>

    <!-- Statistik & Tabel sama seperti sebelumnya -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Total Smartphone</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-2">{{ $smartphones->count() }}</h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Total Brand</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-2">{{ $brands->count() }}</h3>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Data Aktif</p>
            <h3 class="text-2xl font-bold text-emerald-600 mt-2">{{ $smartphones->count() }}</h3>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl">
        <div class="p-6 border-b border-slate-200">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <h3 class="font-bold text-slate-800">Daftar Smartphone</h3>
                <input type="text" id="searchInput" placeholder="Cari smartphone..." onkeyup="filterTable()" class="border border-slate-300 rounded-lg px-4 py-2.5 text-sm w-full sm:w-64">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left whitespace-nowrap" id="smartphoneTable">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">Smartphone</th>
                        <th class="px-5 py-4 font-semibold">Brand</th>
                        <th class="px-5 py-4 font-semibold">Harga</th>
                        <th class="px-5 py-4 font-semibold">RAM</th>
                        <th class="px-5 py-4 font-semibold">Baterai</th>
                        <th class="px-5 py-4 font-semibold">Kamera</th>
                        <th class="px-5 py-4 font-semibold">Jenis Lensa</th>
                        <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($smartphones as $index => $hp)
                        @php
                            $harga = $hp->nilaiHp->where('id_kriteria', 1)->first()->nilai ?? 0;
                            $ram = $hp->nilaiHp->where('id_kriteria', 2)->first()->nilai ?? 0;
                            $penyimpanan = $hp->nilaiHp->where('id_kriteria', 3)->first()->nilai ?? 0;
                            $baterai = $hp->nilaiHp->where('id_kriteria', 4)->first()->nilai ?? 0;
                            $kamera = $hp->nilaiHp->where('id_kriteria', 5)->first()->nilai ?? 0;
                            $jenis_kamera = $hp->nilaiHp->where('id_kriteria', 6)->first()->nilai ?? 0;
                        @endphp
                        <tr data-brand="{{ $hp->brand->nama_brand ?? '' }}" data-name="{{ $hp->nama_hp }}">
                            <td class="px-5 py-4 text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $hp->nama_hp }}</td>
                            <td class="px-5 py-4">{{ $hp->brand->nama_brand ?? '-' }}</td>
                            <td class="px-5 py-4">Rp{{ number_format($harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">{{ (int)$ram }} GB</td>
                            <td class="px-5 py-4">{{ (int)$baterai }} mAh</td>
                            <td class="px-5 py-4">{{ (int)$kamera }} MP</td>
                            <td class="px-5 py-4">{{ (int)$jenis_kamera }} Lensa</td>
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="editData({{ $hp->id_hp }}, '{{ addslashes($hp->nama_hp) }}', {{ $hp->id_brand }}, {{ $hp->id_jenis }}, {{ $hp->tahun_rilis ?? date('Y') }}, {{ $harga }}, {{ $ram }}, {{ $penyimpanan }}, {{ $baterai }}, {{ $kamera }}, {{ $jenis_kamera }})" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-md hover:bg-blue-100">Edit</button>
                                    
                                    <form action="{{ route('admin.smartphone.destroy', $hp->id_hp) }}" method="POST" onsubmit="return confirm('Hapus data ini?')" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-md hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-8 text-center text-slate-500">Belum ada data smartphone.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

{{-- MODAL --}}
<div id="addModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-slate-200 flex justify-between items-center">
            <h2 id="modalTitle" class="text-lg font-bold text-slate-800">Tambah Smartphone</h2>
            <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-700 text-2xl">&times;</button>
        </div>
        <form id="smartphoneForm" action="{{ route('admin.smartphone.store') }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Smartphone</label>
                    <input type="text" id="inputNama" name="nama_hp" required class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Brand</label>
                    <select id="inputBrand" name="id_brand" required class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                        <option value="">Pilih Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id_brand }}">{{ $brand->nama_brand }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jenis HP</label>
                    <select id="inputJenis" name="id_jenis" required class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                        <option value="">Pilih Jenis</option>
                        @foreach($jenis as $j)
                            <option value="{{ $j->id_jenis }}">{{ $j->nama_jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tahun Rilis</label>
                    <input type="number" id="inputTahun" name="tahun_rilis" required placeholder="2024" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Harga (Juta Rp)</label>
                    <input type="number" step="0.01" id="inputHarga" name="harga" required placeholder="5.5" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">RAM (GB)</label>
                    <input type="number" id="inputRam" name="ram" required placeholder="8" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Penyimpanan (GB)</label>
                    <input type="number" id="inputPenyimpanan" name="penyimpanan" required placeholder="256" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Baterai (mAh)</label>
                    <input type="number" id="inputBaterai" name="baterai" required placeholder="5000" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Resolusi Kamera (MP)</label>
                    <input type="number" id="inputKamera" name="kamera" required placeholder="50" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jumlah Lensa Kamera</label>
                    <input type="number" id="inputJenisKamera" name="jenis_kamera" required placeholder="3" class="w-full border border-slate-300 rounded-lg px-4 py-3 text-sm">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-8">
                <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('smartphoneForm').reset();
        document.getElementById('modalTitle').innerText = 'Tambah Smartphone';
        // Reset action form ke rute POST (Create)
        document.getElementById('smartphoneForm').action = "{{ route('admin.smartphone.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('addModal').classList.remove('hidden');
    }

    function editData(id, nama, brandId, jenisId, tahun, harga, ram, penyimpanan, baterai, kamera, jenisKamera) {
        document.getElementById('modalTitle').innerText = 'Edit Smartphone';
        // Ubah action ke rute PUT (Update)
        document.getElementById('smartphoneForm').action = "/admin/smartphone/" + id;
        document.getElementById('formMethod').value = 'PUT';
        
        // Isi Field
        document.getElementById('inputNama').value = nama;
        document.getElementById('inputBrand').value = brandId;
        document.getElementById('inputJenis').value = jenisId;
        document.getElementById('inputTahun').value = tahun;
        document.getElementById('inputHarga').value = harga;
        document.getElementById('inputRam').value = ram;
        document.getElementById('inputPenyimpanan').value = penyimpanan;
        document.getElementById('inputBaterai').value = baterai;
        document.getElementById('inputKamera').value = kamera;
        document.getElementById('inputJenisKamera').value = jenisKamera;
        
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#smartphoneTable tbody tr');
        rows.forEach(row => {
            if (!row.dataset.name) return;
            const name = row.dataset.name.toLowerCase();
            row.style.display = name.includes(search) ? '' : 'none';
        });
    }
</script>
@endsection