@extends('layouts.app')
@section('title', 'Edit User – ServisKu')

@push('styles')
<style>
.role-option {
    display: flex; align-items: center; gap: 1rem;
    padding: 1rem 1.1rem; border: 2px solid var(--border);
    border-radius: 10px; cursor: pointer; transition: all 0.15s;
    margin-bottom: 0.6rem;
}
.role-option:hover { border-color: var(--accent); background: rgba(108,99,255,0.04); }
.role-option input[type="radio"] { display: none; }
.role-option.selected-teknisi { border-color: #9b8fff; background: rgba(108,99,255,0.08); }
.role-option.selected-layanan { border-color: #2ecc71; background: rgba(46,204,113,0.08); }
.role-icon { font-size: 1.5rem; }
.role-info .role-name { font-weight: 600; font-size: 0.9rem; }
.role-info .role-desc { font-size: 0.78rem; color: var(--text-muted); margin-top: 2px; }
.role-dot { width: 18px; height: 18px; border-radius: 50%; border: 2px solid var(--border); margin-left: auto; flex-shrink: 0; transition: all 0.15s; }
.selected-teknisi .role-dot { background: #9b8fff; border-color: #9b8fff; }
.selected-layanan .role-dot { background: #2ecc71; border-color: #2ecc71; }
.pw-toggle { position: relative; }
.pw-toggle input { padding-right: 2.5rem; }
.pw-toggle .eye-btn { position:absolute; right:0.75rem; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--text-muted); font-size:0.9rem; padding:0; }
.pw-note { font-size:0.75rem; color:var(--text-muted); margin-top:3px; }
.user-chip { display:inline-flex; align-items:center; gap:0.5rem; background:var(--surface2); border:1px solid var(--border); border-radius:8px; padding:0.5rem 0.85rem; margin-bottom:1.25rem; }
.user-chip .uc-avatar { width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">✏️ Edit User</h1>
        <p class="page-subtitle">Perbarui data akun pengguna</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width:520px;">
    <div class="card-body">

        {{-- Info user yang diedit --}}
        <div class="user-chip">
            <div class="uc-avatar" style="background:{{ $user->role==='teknisi'?'rgba(108,99,255,0.2)':'rgba(46,204,113,0.2)' }};color:{{ $user->role==='teknisi'?'#9b8fff':'#2ecc71' }};">
                {{ strtoupper(substr($user->name,0,1)) }}
            </div>
            <div>
                <div style="font-size:0.85rem;font-weight:600;">{{ $user->name }}</div>
                <div style="font-size:0.75rem;color:var(--text-muted);">{{ $user->email }}</div>
            </div>
            @if($user->id === auth()->id())
            <span style="font-size:0.72rem;color:var(--accent);margin-left:0.3rem;">● Anda</span>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <div class="pw-toggle">
                    <input type="password" name="password" id="pw1" placeholder="Kosongkan jika tidak ingin ganti">
                    <button type="button" class="eye-btn" onclick="togglePw('pw1',this)">👁️</button>
                </div>
                <p class="pw-note">⚠️ Biarkan kosong jika tidak ingin mengubah password.</p>
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <div class="pw-toggle">
                    <input type="password" name="password_confirmation" id="pw2" placeholder="Ulangi password baru">
                    <button type="button" class="eye-btn" onclick="togglePw('pw2',this)">👁️</button>
                </div>
            </div>

            <div class="form-group">
                <label>Role *</label>
                @php $currentRole = old('role', $user->role); @endphp
                <label class="role-option {{ $currentRole==='teknisi'?'selected-teknisi':'' }}" id="opt-teknisi" onclick="selectRole('teknisi')">
                    <input type="radio" name="role" value="teknisi" {{ $currentRole==='teknisi'?'checked':'' }}>
                    <span class="role-icon">🔧</span>
                    <div class="role-info">
                        <div class="role-name">Teknisi</div>
                        <div class="role-desc">Akses halaman antrian servis & update status HP</div>
                    </div>
                    <span class="role-dot"></span>
                </label>
                <label class="role-option {{ $currentRole==='layanan'?'selected-layanan':'' }}" id="opt-layanan" onclick="selectRole('layanan')">
                    <input type="radio" name="role" value="layanan" {{ $currentRole==='layanan'?'checked':'' }}>
                    <span class="role-icon">🖥️</span>
                    <div class="role-info">
                        <div class="role-name">Layanan</div>
                        <div class="role-desc">Akses counter penerimaan & pendaftaran HP masuk</div>
                    </div>
                    <span class="role-dot"></span>
                </label>
                @error('role')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan →</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function selectRole(role) {
    document.getElementById('opt-teknisi').className = 'role-option' + (role==='teknisi'?' selected-teknisi':'');
    document.getElementById('opt-layanan').className = 'role-option' + (role==='layanan'?' selected-layanan':'');
    document.querySelector('input[value="'+role+'"]').checked = true;
}
function togglePw(id, btn) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'password' ? '👁️' : '🙈';
}
</script>
@endpush
