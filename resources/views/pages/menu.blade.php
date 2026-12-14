@extends('layouts.app')

@section('content')
<div class="card">
    <h2 style="color: #0f172a; margin-bottom: 4px;">📁 Katalog Kategori & Standar Penyimpanan Lab</h2>
    <p style="font-size: 13px; color: #64748b;">Ringkasan jumlah stok berdasarkan tipe bahan kimia serta panduan penyimpanan aman.</p>

    <div class="stat-grid" style="margin-bottom: 24px;">
        @forelse($kategoriRingkasan as $tipe => $jumlah)
            <div class="stat-card">
                <span style="font-size: 12px; color: #0f766e; font-weight: bold;">KATEGORI: {{ strtoupper($tipe) }}</span>
                <h3>{{ $jumlah }} <span style="font-size: 14px; font-weight: normal; color: #64748b;">item</span></h3>
            </div>
        @empty
            <p style="color: #94a3b8; font-size: 14px;">Belum ada kategori bahan yang tercatat.</p>
        @endforelse
    </div>

    <h3 style="color: #0f766e; margin-bottom: 12px;">📋 Panduan Umum Penanganan Bahan Kimia (SOP)</h3>
    <table class="table-lab">
        <thead>
            <tr>
                <th>Klasifikasi Bahan</th>
                <th>Aturan Penyimpanan</th>
                <th>Tindakan Jika Mendekati Expired</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Reagen & Larutan Standar</strong></td>
                <td>Simpan di lemari tertutup pada suhu ruang terkontrol (15°C – 25°C) dan hindari sinar matahari langsung.</td>
                <td>Lakukan uji standarisasi ulang atau ajukan pembelian stok baru 30 hari sebelum tanggal kedaluwarsa.</td>
            </tr>
            <tr>
                <td><strong>Bahan Asam & Korosif</strong></td>
                <td>Pisahkan dari bahan basa dan organik di dalam lemari asam (*fume hood*) dengan wadah penampung tumpahan.</td>
                <td>Periksa keutuhan segel botol secara berkala dan siapkan label limbah B3 jika melewati batas simpan.</td>
            </tr>
            <tr>
                <td><strong>Pelarut Mudah Terbakar</strong></td>
                <td>Simpan di *flammable cabinet* yang memiliki ventilasi baik dan jauh dari sumber panas atau percikan api.</td>
                <td>Segera pindahkan ke area karantina limbah kimia apabila masa berlaku habis.</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
