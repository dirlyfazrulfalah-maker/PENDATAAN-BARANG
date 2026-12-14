@extends('layouts.app')

@section('content')
<div class="card">
    <h2 style="color: #0f172a; margin-bottom: 4px;">📊 Dashboard Rangkuman Inventaris</h2>
    <p style="font-size: 13px; color: #64748b;">Ringkasan kondisi stok bahan kimia dan status masa simpan di laboratorium.</p>

    <!-- 4 Kartu Statistik -->
    <div class="stat-grid">
        <div class="stat-card">
            <span style="font-size: 12px; color: #64748b; font-weight: bold;">TOTAL PRODUK</span>
            <h3 style="color: #0f172a;">{{ $total }}</h3>
        </div>
        <div class="stat-card aman">
            <span style="font-size: 12px; color: #059669; font-weight: bold;">STATUS AMAN</span>
            <h3 style="color: #059669;">{{ $aman }}</h3>
        </div>
        <div class="stat-card hampir">
            <span style="font-size: 12px; color: #d97706; font-weight: bold;">HAMPIR EXPIRED (≤ 30 Hari)</span>
            <h3 style="color: #d97706;">{{ $hampir }}</h3>
        </div>
        <div class="stat-card expired">
            <span style="font-size: 12px; color: #dc2626; font-weight: bold;">SUDAH EXPIRED</span>
            <h3 style="color: #dc2626;">{{ $expired }}</h3>
        </div>
    </div>
</div>

<!-- Tabel Peringatan di Dashboard -->
<div class="card">
    <div class="card-header-flex">
        <div>
            <h3 style="color: #991b1b;">⚠️ Peringatan Bahan Kimia Perlu Tindakan</h3>
            <p style="font-size: 13px; color: #64748b;">Daftar bahan yang mendekati masa kedaluwarsa atau sudah melewati batas simpan.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="btn btn-primary">Lihat Semua Produk &rarr;</a>
    </div>

    <table class="table-lab">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Tanggal Kedaluwarsa</th>
                <th>Sisa Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peringatanProduks as $item)
            <tr>
                <td><strong>{{ $item->nama_produk }}</strong></td>
                <td>{{ $item->ex_date }}</td>
                <td>{{ $item->sisa_hari }} hari</td>
                <td><span class="badge badge-{{ $item->warna }}">{{ $item->status }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #059669; padding: 20px;">
                    ✅ Semua bahan kimia dalam kondisi aman (tidak ada yang hampir kedaluwarsa).
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
