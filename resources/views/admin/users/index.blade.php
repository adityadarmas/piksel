@extends('layouts.app')
@section('title', 'Manajemen User – ServisKu')

@push('styles')
<style>
.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.role-teknisi { background: rgba(108,99,255,0.15); color: #9b8fff; border: 1px solid rgba(108,99,255,0.3); }
.role-layanan { background: rgba(46,204,113,0.15); color: #2ecc71; border: 1px solid rgba(46,204,113,0.3); }

.avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; font-weight: 700;
    flex-shrink: 0;
}
.avatar-teknisi { background: rgba(108,99,255,0.2); color: #9b8fff; }
.avatar-layanan { background: rgba(46,204,113,0.2); color: #2ecc71; }

.user-row { display: flex; align-items: center; gap: 0.75rem; }

.stat-bar {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.stat-pill {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 0.65rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.85rem;
}
.stat-pill .num { font-family: 'Syne', sans-serif; font-size: 1.3rem; font-weight: 700; }

.modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:999; align-items:center; justify-content:center; }
.modal-overlay.open { display:flex; }
.modal-box { background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:2rem; width:100%; max-width:400px; }
.modal-title { font-family:'Syne',sans-serif; font-size:1.1rem; font-weight:700; margin-bottom:0.4rem; }
.modal-sub { color:var(--text-muted); font-size:0.85rem; margin-bottom:1.5rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">👥 Manajemen User</h1>
        <p class="page-subtitle">Kelola akun teknisi dan staff layanan</p>
    </div>
    <div style="display:flex;gap:0.6rem;">
        <a href="{{ route('teknisi.dashboard') }}" class="btn btn-ghost">← Dashboard</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah User</a>
    </div>
</div>

{{-- Statistik --}}
<div class="stat-bar">
    <div class="stat-pill">
        <div style="width:10px;height:10px;border-radius:50%;background:#9b8fff;"></div>
        <div>
            <div class="num">{{ $users->where('role','teknisi')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.75rem;">Teknisi</div>
        </div>
    </div>
    <div class="stat-pill">
        <div style="width:10px;height:10px;border-radius:50%;background:#2ecc71;"></div>
        <div>
            <div class="num">{{ $users->where('role','layanan')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.75rem;">Layanan</div>
        </div>
    </div>
    <div class="stat-pill">
        <div style="width:10px;height:10px;border-radius:50%;background:var(--text-muted);"></div>
        <div>
            <div class="num">{{ $users->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.75rem;">Total User</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar Akun</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div class="user-row">
                        <div class="avatar avatar-{{ $user->role }}">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:500;">{{ $user->name }}</div>
                            @if($user->id === auth()->id())
                            <div style="font-size:0.72rem;color:var(--accent);">● Akun Anda</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="color:var(--text-muted);font-size:0.85rem;">{{ $user->email }}</td>
                <td>
                    <span class="role-badge role-{{ $user->role }}">
                        {{ $user->role === 'teknisi' ? '🔧' : '🖥️' }}
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td style="color:var(--text-muted);font-size:0.8rem;">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div style="display:flex;gap:0.4rem;">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-ghost btn-sm">✏️ Edit</a>
                        @if($user->id !== auth()->id())
                        <button onclick="openHapus({{ $user->id }}, '{{ $user->name }}')"
                            class="btn btn-sm" style="background:rgba(255,71,87,0.15);color:#ff4757;border:1px solid rgba(255,71,87,0.3);">
                            🗑️ Hapus
                        </button>
                        @else
                        <span style="font-size:0.75rem;color:var(--text-muted);padding:0.3rem 0.5rem;">–</span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:3rem;color:var(--text-muted);">
                    Belum ada user. <a href="{{ route('admin.users.create') }}" style="color:var(--accent);">Tambah sekarang →</a>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-overlay" id="modal-hapus">
    <div class="modal-box">
        <div class="modal-title">🗑️ Hapus User</div>
        <p class="modal-sub">Hapus akun <strong id="hapus-nama"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
        <form method="POST" id="form-hapus">
            @csrf @method('DELETE')
            <div style="display:flex;gap:0.6rem;">
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                <button type="button" onclick="closeHapus()" class="btn btn-ghost">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openHapus(id, nama) {
    document.getElementById('hapus-nama').textContent = nama;
    document.getElementById('form-hapus').action = '/admin/users/' + id;
    document.getElementById('modal-hapus').classList.add('open');
}
function closeHapus() {
    document.getElementById('modal-hapus').classList.remove('open');
}
document.getElementById('modal-hapus').addEventListener('click', function(e) {
    if (e.target === this) closeHapus();
});
</script>
@endpush

@endsection
