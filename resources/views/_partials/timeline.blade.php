<div class="card" style="margin-top:1.25rem;">
    <div class="card-header">📋 Riwayat Status</div>
    <div class="card-body">
        @if($riwayat->count() === 0)
            <p style="color:var(--text-muted);font-size:0.875rem;">Belum ada riwayat.</p>
        @else
        <div style="position:relative;">
            @foreach($riwayat as $item)
            <div style="display:flex;gap:1rem;padding-bottom:1.25rem;position:relative;">
                @if(!$loop->last)
                <div style="position:absolute;left:15px;top:32px;bottom:0;width:2px;background:var(--border);"></div>
                @endif
                <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:0.9rem;z-index:1;
                    @if($item->status==='diterima') background:rgba(241,196,15,0.1);border:2px solid rgba(241,196,15,0.4);
                    @elseif($item->status==='proses') background:rgba(108,99,255,0.1);border:2px solid rgba(108,99,255,0.4);
                    @else background:rgba(46,204,113,0.1);border:2px solid rgba(46,204,113,0.4);
                    @endif">
                    @if($item->status==='diterima') 📥
                    @elseif($item->status==='proses') 🔧
                    @else ✅ @endif
                </div>
                <div style="flex:1;padding-top:4px;">
                    <div style="font-weight:600;font-size:0.9rem;">
                        @if($item->status==='diterima') HP Diterima
                        @elseif($item->status==='proses') Sedang Diproses
                        @else Servis Selesai @endif
                    </div>
                    @if($item->keterangan)
                        <div style="font-size:0.82rem;color:var(--text-muted);margin-top:2px;">{{ $item->keterangan }}</div>
                    @endif
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:4px;">
                        {{ $item->created_at->format('d M Y, H:i') }}
                        @if($item->user)
                            · oleh <strong>{{ $item->user->name }}</strong>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
