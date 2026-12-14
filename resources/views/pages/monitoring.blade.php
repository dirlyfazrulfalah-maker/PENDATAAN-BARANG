@extends('layouts.app')

@section('content')
<div class="card">
    <h2 style="color: #0f172a; margin-bottom: 4px;">📈 Pusat Monitoring & Audit Kedaluwarsa</h2>
    <p style="font-size: 13px; color: #64748b;">Pemantauan khusus bahan kimia yang memerlukan karantina, pemusnahan limbah, atau pengadaan ulang.</p>
</div>

<!-- Bagian 1: Bahan Sudah Expired -->
<div class="card" style="border-left: 5px solid #ef4444;">
    <div class="card-header-flex">
        <div>
            <h3 style="color: #991b1b;">🚨 1. Bahan Sudah Kedaluwarsa (Wajib Karantina / Disposal)</h3>
            <p style="font-size: 13px; color: #64748b;">Bahan di bawah ini dilarang digunakan untuk pengujian laboratorium.</p>
        </div>
        <span class="badge badge-danger">{{ $sudahExpired->count() }} Item</span>
    </div>

    <table class="table-lab">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Tipe</th>
                <th>Tanggal Expired</th>
                <th>Keterlambatan</th>
                <th>Rekomendasi Tindakan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sudahExpired as $item)
            <tr>
                <td><strong>{{ $item->nama_produk }}</strong></td>
                <td>{{ $item->tipe_barang }}</td>
                <td>{{ $item->ex_date }}</td>
                <td><span class="badge badge-danger">Lewat {{ abs($item->sisa_hari) }} hari</span></td>
                <td style="font-size: 13px; color: #991b1b;">Pindahkan ke ruang limbah B3 & buat berita acara pemusnahan.</td>
                <td><a href="{{ route('produk.show', $item->id) }}" class="btn btn-info">Detail</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #059669; padding: 16px;">✅ Tidak ada bahan yang melewati masa kedaluwarsa.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Bagian 2: Bahan Hampir Expired -->
<div class="card" style="border-left: 5px solid #f59e0b;">
    <div class="card-header-flex">
        <div>
            <h3 style="color: #92400e;">⚠️ 2. Bahan Hampir Kedaluwarsa (≤ 30 Hari ke Depan)</h3>
            <p style="font-size: 13px; color: #64748b;">Prioritaskan pemakaian (*First-Expired, First-Out*) atau ajukan pengadaan ulang.</p>
        </div>
        <span class="badge badge-warning">{{ $hampirExpired->count() }} Item</span>
    </div>

    <table class="table-lab">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Tipe</th>
                <th>Tanggal Expired</th>
                <th>Sisa Waktu</th>
                <th>Rekomendasi Tindakan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hampirExpired as $item)
            <tr>
                <td><strong>{{ $item->nama_produk }}</strong></td>
                <td>{{ $item->tipe_barang }}</td>
                <td>{{ $item->ex_date }}</td>
                <td><span class="badge badge-warning">Sisa {{ $item->sisa_hari }} hari</span></td>
                <td style="font-size: 13px; color: #92400e;">Gunakan terlebih dahulu atau siapkan dokumen pengadaan ulang.</td>
                <td><a href="{{ route('produk.show', $item->id) }}" class="btn btn-info">Detail</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #059669; padding: 16px;">✅ Tidak ada bahan yang mendekati kedaluwarsa dalam 30 hari ke depan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
