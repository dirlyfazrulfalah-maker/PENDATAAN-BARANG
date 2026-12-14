@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header-flex">
        <div>
            <h2 style="color: #0f172a;">👥 Manajemen Admin & Pengguna</h2>
            <p style="font-size: 13px; color: #64748b;">Memantau personel yang sedang aktif dan pengaturan hak akses Admin (Maksimal 3 Admin).</p>
        </div>
        <span class="badge badge-role">Kuota Admin: {{ $jumlahAdmin }} / 3</span>
    </div>

    <!-- Form Tambah Admin (Hanya Muncul untuk Admin & Jika Kuota < 3) -->
    @if(Auth::user()->role === 'admin')
        <div style="background: #f8fafc; padding: 16px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
            <h4 style="margin-bottom: 8px; color: #0f766e;">+ Tambah Admin Baru (Wajib Email Terdaftar)</h4>
            @if($jumlahAdmin < 3)
                <form action="{{ route('admin.angkat') }}" method="POST" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    @csrf
                    <input type="email" name="email" class="form-control" style="max-width: 320px;" placeholder="Masukkan email pengguna terdaftar..." required>
                    <button type="submit" class="btn btn-primary">Jadikan Admin</button>
                </form>
            @else
                <p style="font-size: 13px; color: #dc2626; font-weight: bold;">Kuota maksimal 3 Admin sudah penuh.</p>
            @endif
        </div>
    @endif

    <table class="table-lab">
        <thead>
            <tr>
                <th>Nama Personel</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status Koneksi</th>
                <th>Terakhir Aktif</th>
                @if(Auth::user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                @php
                    $isOnline = $u->last_seen && \Carbon\Carbon::parse($u->last_seen)->gt(now()->subMinutes(2));
                @endphp
                <tr>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge badge-role">{{ strtoupper($u->role) }}</span></td>
                    <td>
                        @if($isOnline)
                            <span class="badge badge-success">● ONLINE</span>
                        @else
                            <span style="color: #94a3b8; font-size: 13px;">○ Offline</span>
                        @endif
                    </td>
                    <td style="font-size: 13px; color: #64748b;">
                        {{ $u->last_seen ? \Carbon\Carbon::parse($u->last_seen)->diffForHumans() : 'Belum aktif' }}
                    </td>
                    @if(Auth::user()->role === 'admin')
                        <td>
                            @if($u->id !== Auth::id())
                                <form action="{{ route('admin.user.hapus', $u->id) }}" method="POST" onsubmit="return confirm('Keluarkan pengguna {{ $u->name }} dari sistem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Keluarkan</button>
                                </form>
                            @else
                                <span style="font-size: 12px; color: #94a3b8;">Akun Anda</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
