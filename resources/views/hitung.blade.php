@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">Kalkulator Dinamis</h2>

    <form id="formHitung" method="POST" action="{{ route('hitung.proses') }}">
        @csrf
        <div id="variabelContainer">
            <!-- Variabel pertama default -->
            <div class="flex items-center gap-2 mb-2 variabel-item">
                <input type="text" name="nama_variabel[]" placeholder="Nama Variabel" class="border p-2 rounded w-1/3">
                <select name="operator[]" class="border p-2 rounded w-1/6">
                    <option value="+">+</option>
                    <option value="-">-</option>
                    <option value="*">*</option>
                    <option value="/">/</option>
                </select>
                <input type="number" step="0.01" name="nilai[]" placeholder="Nilai" class="border p-2 rounded w-1/3">
            </div>
        </div>

        <!-- Select box aksi -->
        <div class="mt-4 flex gap-4">
            <button type="button" id="btnTambah" class="bg-blue-500 text-white px-4 py-2 rounded">
                Tambah Variabel
            </button>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">
                Hitung
            </button>
        </div>
    </form>

    <!-- Hasil perhitungan -->
    @if(isset($hasil))
        <div class="mt-6 p-4 bg-green-100 border rounded">
            <p><strong>Rumus:</strong> {{ $rumus }}</p>
            <p><strong>Hasil:</strong> {{ $hasil }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mt-6 p-4 bg-red-100 border rounded text-red-600">
            {{ session('error') }}
        </div>
    @endif
</div>

<script>
    const btnTambah = document.getElementById('btnTambah');
    const container = document.getElementById('variabelContainer');

    btnTambah.addEventListener('click', () => {
        const div = document.createElement('div');
        div.classList.add('flex','items-center','gap-2','mb-2','variabel-item');
        div.innerHTML = `
            <input type="text" name="nama_variabel[]" placeholder="Nama Variabel" class="border p-2 rounded w-1/3">
            <select name="operator[]" class="border p-2 rounded w-1/6">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            <input type="number" step="0.01" name="nilai[]" placeholder="Nilai" class="border p-2 rounded w-1/3">
        `;
        container.appendChild(div);
    });
</script>
@endsection
