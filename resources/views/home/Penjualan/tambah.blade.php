@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
        <h2>Tambah Transaksi Penjualan</h2>

        {{-- Tampilkan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('Penjualan.store') }}" method="post">
            @csrf

            {{-- Tanggal Penjualan --}}
            <div class="mb-3">
                <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan</label>
                <input type="date" class="form-control" name="tanggal_penjualan" value="{{ old('tanggal_penjualan') }}" required>
            </div>

            {{-- Pilih Barang (kirim id_barang) --}}
            <div class="mb-3">
                <label for="id_barang" class="form-label">Pilih Barang</label>
                <select class="form-select" id="barangSelect" name="id_barang" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($Barang as $barang)
                        <option value="{{ $barang->id }}"
                                data-harga="{{ $barang->harga }}"
                                data-diskon="{{ $barang->diskon }}">
                            {{ $barang->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Harga dan Diskon (readonly) --}}
            <div class="row mb-3">
                <div class="col">
                    <label for="harga" class="form-label">Harga Satuan</label>
                    <input type="number" class="form-control" id="harga" readonly>
                </div>
                <div class="col">
                    <label for="diskon" class="form-label">Diskon (%)</label>
                    <input type="number" class="form-control" id="diskon" readonly>
                </div>
            </div>

            {{-- Nama Pembeli --}}
            <div class="mb-3">
                <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                <input type="text" class="form-control" name="nama_pembeli" value="{{ old('nama_pembeli') }}" required>
            </div>

            {{-- Jumlah Beli (digunakan hanya di UI untuk hitung total) --}}
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah Beli</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" value="1" required>
            </div>

            {{-- Total Harga (dikirim ke backend) --}}
            <div class="mb-3">
                <label for="total_harga" class="form-label">Total Harga</label>
                <input type="number" class="form-control" name="total_harga" id="total_harga" readonly required>
            </div>

            {{-- Bayar & Kembalian (UI only) --}}
            <div class="row mb-3">
                <div class="col">
                    <label for="bayar" class="form-label">Bayar</label>
                    <input type="number" class="form-control" id="bayar">
                </div>
                <div class="col">
                    <label for="kembalian" class="form-label">Kembalian</label>
                    <input type="number" class="form-control" id="kembalian" readonly>
                </div>
            </div>

            {{-- Pilih Kasir (kirim id_user) --}}
            <div class="mb-3">
                <label class="form-label">Nama Kasir</label>
                <select class="form-select" name="id_user" required>
                    <option value="">-- Pilih Kasir --</option>
                    @foreach ($User as $u)
                        <option value="{{ $u->id }}">{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="{{ route('Penjualan.index') }}" class="btn btn-warning">Kembali ke Index Penjualan</a>
        </form>
    </div>

    {{-- Script perhitungan otomatis --}}
    <script>
        const barangSelect = document.getElementById('barangSelect');
        const hargaInput = document.getElementById('harga');
        const diskonInput = document.getElementById('diskon');
        const jumlahInput = document.getElementById('jumlah');
        const totalHargaInput = document.getElementById('total_harga');
        const bayarInput = document.getElementById('bayar');
        const kembalianInput = document.getElementById('kembalian');

        function hitungTotal() {
            const harga = parseFloat(hargaInput.value) || 0;
            const diskon = parseFloat(diskonInput.value) || 0;
            const jumlah = parseInt(jumlahInput.value) || 0;
            const hargaSetelahDiskon = harga - (harga * diskon / 100);
            const total = hargaSetelahDiskon * jumlah;
            totalHargaInput.value = Math.round(total);
        }

        barangSelect.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            hargaInput.value = selected?.getAttribute('data-harga') || '';
            diskonInput.value = selected?.getAttribute('data-diskon') || '';
            hitungTotal();
        });

        jumlahInput.addEventListener('input', hitungTotal);

        bayarInput.addEventListener('input', function () {
            const total = parseFloat(totalHargaInput.value) || 0;
            const bayar = parseFloat(bayarInput.value) || 0;
            const kembali = bayar - total;
            kembalianInput.value = kembali >= 0 ? Math.round(kembali) : 0;
        });
    </script>
@endsection
