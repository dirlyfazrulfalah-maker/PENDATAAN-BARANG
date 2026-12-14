@extends('layouts.app')

@section('content')
    <div class="bg-white p-4 rounded shadow-sm" style="max-width: 600px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Detail Informasi Produk</h5>
            <a href="{{ route('produk.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>
        <table class="table table-bordered">
            <tr>
                <th width="35%">Nama Produk Xyz</th>
                <td>{{ $produk->nama_produk }}</td>
            </tr>
            <tr>
                <th>Tanggal Kedaluwarsa</th>
                <td>{{ $produk->ex_date }}</td>
            </tr>
            <tr>
                <th>Tipe Barang</th>
                <td>{{ $produk->tipe_barang }}</td>
            </tr>
            <tr>
                <th>Status Saat Ini</th>
                <td><span class="badge bg-{{ $produk->warna }}">{{ $produk->status }}</span> ({{ $produk->sisa_hari }} hari)
                </td>
            </tr>
        </table>
    </div>
@endsection
