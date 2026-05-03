@extends('layouts.app')
@section('title', 'Dashboard Teknisi – Piksel')
@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">🔧 Antrian Servis</h1>
            <p class="page-subtitle">HP yang perlu ditangani</p>
        </div>
    </div>

    @php
        $stats = [
            ['status' => 'diterima', 'label' => 'Diterima', 'color' => '#f1c40f'],
            ['status' => 'antri', 'label' => 'Antri', 'color' => '#e67e22'],
            ['status' => 'proses_cek', 'label' => 'Proses Cek', 'color' => '#3498db'],
            ['status' => 'proses_perbaikan', 'label' => 'Proses Perbaikan', 'color' => '#6c63ff'],
            ['status' => 'proses', 'label' => 'Proses', 'color' => '#9b59b6'],
            ['status' => 'selesai', 'label' => 'Selesai', 'color' => '#2ecc71'],
            ['status' => 'selesai_ambil', 'label' => 'Selesai & Diambil', 'color' => '#27ae60'],
            ['status' => 'selesai_belum_ambil', 'label' => 'Selesai Belum Ambil', 'color' => '#1abc9c'],
            ['status' => 'cancel_ambil', 'label' => 'Cancel (Diambil)', 'color' => '#e74c3c'],
            ['status' => 'cancel_belum_ambil', 'label' => 'Cancel Belum Ambil', 'color' => '#c0392b'],
        ];
    @endphp

    <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:0.75rem;margin-bottom:1.5rem;">
        @foreach ($stats as $s)
            <div class="card" style="border-top:3px solid {{ $s['color'] }};">
                <div class="card-body" style="text-align:center;padding:0.85rem 0.5rem;">
                    <div style="font-size:1.6rem;font-family:'Syne',sans-serif;font-weight:700;">
                        {{ $data->where('status', $s['status'])->count() }}
                    </div>
                    <div style="color:var(--text-muted);font-size:0.72rem;margin-top:4px;line-height:1.3;">
                        {{ $s['label'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="card" style="border-top:3px solid #f1c40f;">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:1.8rem;font-family:'Syne',sans-serif;font-weight:700;">{{ $data->where('status','diterima')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.82rem;margin-top:4px;">Menunggu</div>
        </div>
    </div>
    <div class="card" style="border-top:3px solid #6c63ff;">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:1.8rem;font-family:'Syne',sans-serif;font-weight:700;">{{ $data->where('status','proses')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.82rem;margin-top:4px;">Diproses</div>
        </div>
    </div>
    <div class="card" style="border-top:3px solid #2ecc71;">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:1.8rem;font-family:'Syne',sans-serif;font-weight:700;">{{ $data->where('status','selesai')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.82rem;margin-top:4px;">Selesai</div>
        </div>
    </div>
</div> --}}

    <div class="card">
        <div class="card-header">Total: {{ $data->total() }} unit</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Pelanggan</th>
                        <th>HP</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        @php
                            $allStatus = [
                                'diterima' => ['label' => 'Diterima', 'color' => '#f1c40f'],
                                'antri' => ['label' => 'Antri', 'color' => '#e67e22'],
                                'proses_cek' => ['label' => 'Proses Cek', 'color' => '#3498db'],
                                'proses_perbaikan' => ['label' => 'Proses Perbaikan', 'color' => '#6c63ff'],
                                'proses' => ['label' => 'Proses', 'color' => '#9b59b6'],
                                'selesai' => ['label' => 'Selesai', 'color' => '#2ecc71'],
                                'selesai_ambil' => ['label' => 'Selesai & Diambil', 'color' => '#27ae60'],
                                'selesai_belum_ambil' => ['label' => 'Selesai Belum Ambil', 'color' => '#1abc9c'],
                                'cancel_ambil' => ['label' => 'Cancel (Diambil)', 'color' => '#e74c3c'],
                                'cancel_belum_ambil' => ['label' => 'Cancel Belum Ambil', 'color' => '#c0392b'],
                            ];
                            $currentColor = $allStatus[$item->status]['color'] ?? '#888';
                            $showNota = in_array($item->status, ['selesai', 'selesai_ambil', 'selesai_belum_ambil']);
                            $showWa = in_array($item->status, ['selesai', 'selesai_ambil', 'selesai_belum_ambil']);
                        @endphp
                        <tr>
                            <td><code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code></td>
                            <td>
                                <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                                <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                            </td>
                            <td>{{ $item->merk_hp }} {{ $item->model_hp }}</td>
                            <td style="max-width:180px;">
                                <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">
                                    {{ $item->keluhan }}</div>
                            </td>

                            {{-- Badge status --}}
                            <td>
                                <span
                                    style="
            display:inline-block;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:600;
            background:{{ $currentColor }}22;color:{{ $currentColor }};border:1px solid {{ $currentColor }}55;
            white-space:nowrap;
        ">{{ $item->status_label }}</span>
                            </td>

                            <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M') }}
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div style="display:flex;gap:0.35rem;flex-wrap:wrap;align-items:center;">

                                    {{-- Dropdown ubah status --}}
                                    <form method="POST" action="{{ route('teknisi.updateStatus', $item) }}"
                                        id="form-status-{{ $item->id }}">
                                        @csrf
                                        <select name="status"
                                            onchange="document.getElementById('form-status-{{ $item->id }}').submit()"
                                            style="
                        background:var(--surface2);border:1px solid var(--border);
                        border-radius:7px;padding:4px 8px;font-size:0.78rem;
                        color:var(--text);font-family:'DM Sans',sans-serif;cursor:pointer;
                    ">
                                            @foreach ($allStatus as $val => $opt)
                                                <option value="{{ $val }}"
                                                    {{ $item->status === $val ? 'selected' : '' }}>
                                                    {{ $opt['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    {{-- Nota & WA --}}
                                    @if ($showNota)
                                        <a href="{{ route('layanan.nota-harga', $item) }}" class="btn btn-sm"
                                            style="background:#2ecc71;color:#0f1a14;">💰 Nota</a>
                                    @endif
                                    @if ($showWa)
                                        <a href="{{ $item->whatsappLinkSelesai() }}" target="_blank" class="btn btn-sm"
                                            style="background:#25D366;color:white;">📲 WA</a>
                                    @endif

                                    <a href="{{ route('teknisi.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted);">
                                Tidak ada antrian servis saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                {{-- <tbody>
            @forelse($data as $item)
                <tr>
                    <td><code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code></td>
                    <td>
                        <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                        <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                    </td>
                    <td>{{ $item->merk_hp }} {{ $item->model_hp }}</td>
                    <td style="max-width:180px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">{{ $item->keluhan }}</div>
                    </td>
                    <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                    <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M') }}</td>
                    <td>
                        <div style="display:flex;gap:0.35rem;flex-wrap:wrap;align-items:center;">
                            @if ($item->status !== 'proses' && $item->status !== 'selesai')
                            <form method="POST" action="{{ route('teknisi.updateStatus', $item) }}">
                                @csrf
                                <input type="hidden" name="status" value="proses">
                                <button class="btn btn-sm" style="background:#6c63ff;color:white;">▶ Proses</button>
                            </form>
                            @endif

                            @if ($item->status === 'proses')
                            <a href="{{ route('teknisi.show', $item) }}" class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;">✓ Selesai</a>
                            @endif

                            @if ($item->status === 'selesai')
                            <a href="{{ route('teknisi.nota-harga', $item) }}" class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;">💰 Nota</a>
                            <a href="{{ $item->whatsappLinkSelesai() }}" target="_blank" class="btn btn-sm" style="background:#25D366;color:white;">📲 WA</a>
                            @endif

                            <a href="{{ route('teknisi.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted);">
                        Tidak ada antrian servis saat ini.
                    </td>
                </tr>
            @endforelse
            </tbody> --}}
            </table>
        </div>
    </div>

    {{ $data->links() }}
@endsection
