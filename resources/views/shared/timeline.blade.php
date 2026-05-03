@php $statusConfig = \App\Models\ServisHp::$statusConfig; @endphp

<div class="card" style="margin-top:1.25rem;">
    <div class="card-header">📋 Riwayat Status</div>
    <div class="card-body">
        @if($riwayat->count() === 0)
            <p style="color:var(--text-muted);font-size:0.875rem;">Belum ada riwayat.</p>
        @else
        <div style="position:relative;">
            @foreach($riwayat as $item)
            @php
                $cfg   = $statusConfig[$item->status] ?? ['icon' => '❓', 'label' => $item->status, 'color' => '#888'];
                $color = $cfg['color'];
            @endphp
            <div style="display:flex;gap:1rem;padding-bottom:1.25rem;position:relative;">
                @if(!$loop->last)
                <div style="position:absolute;left:15px;top:32px;bottom:0;width:2px;background:var(--border);"></div>
                @endif
                <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;
                    justify-content:center;font-size:0.85rem;z-index:1;
                    background:{{ $color }}18;border:2px solid {{ $color }}55;">
                    {{ $cfg['icon'] }}
                </div>
                <div style="flex:1;padding-top:4px;">
                    <div style="font-weight:600;font-size:0.9rem;color:{{ $color }};">
                        {{ $cfg['label'] }}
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
