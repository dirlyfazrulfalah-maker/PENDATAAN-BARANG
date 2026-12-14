@extends('layouts.app')

@section('content')
<!-- Banner Peringatan Otomatis -->
@if($expired > 0)
    <div class="alert-banner-danger">
        <strong>🚨 PERINGATAN KEDALUWARSA:</strong> Terdapat <strong>{{ $expired }} bahan kimia we</strong> yang sudah melewati tanggal kedaluwarsa! Harap segera dipisahkan.
    </div>
@endif

@if($hampir > 0)
    <div class="alert-banner-warning">
        <strong>⚠️ PERHATIAN (HAMPIR EXPIRED):</strong> Terdapat <strong>{{ $hampir }} bahan kimia</strong> yang akan kedaluwarsa dalam 30 hari ke depan.
    </div>
@endif

@if ($errors->any())
    <div class="alert-banner-danger">
        <strong>Gagal menyimpan data:</strong> {{ $errors->first() }}
    </div>
@endif

<div class="card">
    <div class="card-header-flex">
        <div>
            <h2 style="color: #0f172a;">🧪 Data Produk & Reagen Kimia</h2>
            <p style="font-size: 13px; color: #64748b;">Pemantauan masa simpan, lampiran dokumen (PDF/Word/Excel), dan status kedaluwarsa.</p>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <span class="badge badge-role">Total: {{ $total }}</span>
            <span class="badge badge-success">Aman: {{ $aman }}</span>
            <span class="badge badge-warning">Hampir Exp: {{ $hampir }}</span>
            <span class="badge badge-danger">Expired: {{ $expired }}</span>

            @if(Auth::user()->role === 'admin')
                <button type="button" class="btn btn-primary" onclick="bukaModal('modalTambah')">
                    + Tambah Produk Baru
                </button>
            @endif
        </div>
    </div>

    <table class="table-lab">
        <thead>
            <tr>
                <th>NAMA PRODUCT</th>
                <th>EX_DATE</th>
                <th>TYPE</th>
                <th>DOKUMEN</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $item)
            <tr>
                <td><strong>{{ $item->nama_produk }}</strong></td>
                <td>{{ $item->ex_date }}</td>
                <td>{{ $item->tipe_barang }}</td>
                <td>
                    @if($item->file_dokumen)
                        <a href="{{ asset('storage/' . $item->file_dokumen) }}" target="_blank" style="color: #0d9488; font-weight: bold; text-decoration: none; font-size: 13px;">
                            📄 Buka File
                        </a>
                    @else
                        <span style="color: #94a3b8; font-size: 12px;">-</span>
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $item->warna }}">{{ $item->status }} ({{ $item->sisa_hari }} hari)</span>
                </td>
                <td>
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                        <!-- Tombol Pop-up Detail (Admin & User) -->
                        <button type="button" class="btn btn-info" onclick="bukaModal('modalDetail{{ $item->id }}')">Detail</button>

                        <!-- Tombol Pop-up Edit & Hapus (Khusus Admin) -->
                        @if(Auth::user()->role === 'admin')
                            <button type="button" class="btn btn-warning" onclick="bukaModal('modalEdit{{ $item->id }}')">Edit</button>
                            <button type="button" class="btn btn-danger" onclick="bukaModal('modalHapus{{ $item->id }}')">Hapus</button>
                        @endif
                    </div>
                </td>
            </tr>

            <!-- POP-UP MODAL DETAIL -->
            <div id="modalDetail{{ $item->id }}" class="modal-overlay">
                <div class="modal-box">
                    <div class="modal-header">
                        <h3 style="color: #0284c7;">📋 Detail Bahan Kimia</h3>
                        <button type="button" class="btn btn-outline" onclick="tutupModal('modalDetail{{ $item->id }}')">✕</button>
                    </div>
                    <table class="table-lab" style="margin-bottom: 16px;">
                        <tr>
                            <th width="40%">Nama Produk</th>
                            <td><strong>{{ $item->nama_produk }}</strong></td>
                        </tr>
                        <tr>
                            <th>Tanggal Kedaluwarsa</th>
                            <td>{{ $item->ex_date }}</td>
                        </tr>
                        <tr>
                            <th>Tipe / Kategori</th>
                            <td>{{ $item->tipe_barang }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="badge badge-{{ $item->warna }}">{{ $item->status }} ({{ $item->sisa_hari }} hari)</span></td>
                        </tr>
                        <tr>
                            <th>File Lampiran</th>
                            <td>
                                @if($item->file_dokumen)
                                    <a href="{{ asset('storage/' . $item->file_dokumen) }}" target="_blank" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                        📄 Unduh / Lihat Dokumen
                                    </a>
                                @else
                                    <span style="color: #94a3b8; font-size: 13px;">Tidak ada dokumen terlampir</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                    <div style="text-align: right;">
                        <button type="button" class="btn btn-outline" onclick="tutupModal('modalDetail{{ $item->id }}')">Tutup</button>
                    </div>
                </div>
            </div>

            <!-- POP-UP MODAL EDIT & HAPUS (KHUSUS ADMIN) -->
            @if(Auth::user()->role === 'admin')
            <!-- Modal Edit -->
            <div id="modalEdit{{ $item->id }}" class="modal-overlay">
                <div class="modal-box">
                    <div class="modal-header">
                        <h3 style="color: #d97706;">✏️ Edit Produk Kimia</h3>
                        <button type="button" class="btn btn-outline" onclick="tutupModal('modalEdit{{ $item->id }}')">✕</button>
                    </div>
                    <form action="{{ route('produk.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Nama Produk / Reagen</label>
                            <input type="text" name="nama_produk" class="form-control" value="{{ $item->nama_produk }}" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Kedaluwarsa (EX_DATE)</label>
                            <input type="date" name="ex_date" class="form-control" value="{{ $item->ex_date }}" required>
                        </div>
                        <div class="form-group">
                            <label>Tipe / Kategori</label>
                            <input type="text" name="tipe_barang" class="form-control" value="{{ $item->tipe_barang }}">
                        </div>
                        <div class="form-group">
                            <label>Ganti Dokumen (Opsional - Word/Excel/PDF Maks 100MB)</label>
                            <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                        </div>
                        <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px;">
                            <button type="button" class="btn btn-outline" onclick="tutupModal('modalEdit{{ $item->id }}')">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Konfirmasi Hapus -->
            <div id="modalHapus{{ $item->id }}" class="modal-overlay">
                <div class="modal-box" style="max-width: 400px; text-align: center;">
                    <h3 style="color: #dc2626; margin-bottom: 10px;">🗑️ Hapus Produk?</h3>
                    <p style="font-size: 14px; color: #475569; margin-bottom: 20px;">
                        Apakah Anda yakin ingin menghapus <strong>{{ $item->nama_produk }}</strong> beserta dokumen lampirannya? Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display: flex; justify-content: center; gap: 10px;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline" onclick="tutupModal('modalHapus{{ $item->id }}')">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus Sekarang</button>
                    </form>
                </div>
            </div>
            @endif

            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #94a3b8; padding: 24px;">Belum ada data produk kimia yang dicatat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- POP-UP MODAL TAMBAH PRODUK (KHUSUS ADMIN) -->
@if(Auth::user()->role === 'admin')
<div id="modalTambah" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 style="color: #0f766e;">🧪 + Tambah Produk Baru</h3>
            <button type="button" class="btn btn-outline" onclick="tutupModal('modalTambah')">✕</button>
        </div>
        <form id="formTambahProduk" action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Produk / Reagen</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="Misal: Asam Sulfat / Camidryl" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kedaluwarsa (EX_DATE)</label>
                <input type="date" name="ex_date" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Tipe / Kategori</label>
                <input type="text" name="tipe_barang" class="form-control" value="Reagen">
            </div>
            <div class="form-group">
                <label>Upload Dokumen Word / Excel / PDF (Maks 100 MB)</label>
                <input type="file" name="file_dokumen" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                <small style="color: #64748b; font-size: 11px;">Format yang didukung: .doc, .docx, .xls, .xlsx, .pdf</small>
            </div>

            <!-- Progress Bar Upload -->
            <div id="progressContainer" class="progress-container">
                <div id="progressBar" class="progress-bar">0%</div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 18px;">
                <button type="button" class="btn btn-outline" onclick="tutupModal('modalTambah')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    function bukaModal(idModal) {
        document.getElementById(idModal).classList.add('show');
    }

    function tutupModal(idModal) {
        document.getElementById(idModal).classList.remove('show');
    }

    const formTambah = document.getElementById('formTambahProduk');
    if (formTambah) {
        formTambah.addEventListener('submit', function(e) {
            const fileInput = formTambah.querySelector('input[type="file"]');
            if (fileInput && fileInput.files.length > 0) {
                e.preventDefault();
                const progressContainer = document.getElementById('progressContainer');
                const progressBar = document.getElementById('progressBar');
                progressContainer.style.display = 'block';

                const formData = new FormData(formTambah);
                const xhr = new XMLHttpRequest();
                xhr.open('POST', formTambah.action, true);

                xhr.upload.onprogress = function(event) {
                    if (event.lengthComputable) {
                        const persen = Math.round((event.loaded / event.total) * 100);
                        progressBar.style.width = persen + '%';
                        progressBar.textContent = 'Mengunggah: ' + persen + '%';
                    }
                };

                xhr.onload = function() {
                    if (xhr.status >= 200 && xhr.status < 400) {
                        window.location.reload();
                    } else {
                        alert('Gagal mengunggah file. Pastikan ukuran maksimal 100 MB dan format sesuai (Word/Excel/PDF).');
                        progressContainer.style.display = 'none';
                    }
                };

                xhr.send(formData);
            }
        });
    }
</script>
@endsection

