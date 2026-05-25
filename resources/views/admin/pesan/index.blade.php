@extends('admin.layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<style>
  .wrap{max-width:1200px;margin:24px auto;padding:0 18px;}
  .top{display:flex;gap:12px;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;}
  .card{background:#fff;border:1px solid rgba(0,0,0,.08);border-radius:16px;overflow:hidden}
  .head{padding:16px 18px;border-bottom:1px solid rgba(0,0,0,.06);display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}
  .title{margin:0;font-weight:900;font-size:1.2rem}
  .muted{color:#667085}
  table{width:100%;border-collapse:collapse}
  th,td{padding:12px 14px;border-bottom:1px solid rgba(0,0,0,.06);vertical-align:top}
  th{font-size:.88rem;text-transform:uppercase;letter-spacing:.06em;color:#667085;text-align:left}
  .badge{display:inline-block;padding:6px 10px;border-radius:999px;background:rgba(245,130,32,.12);border:1px solid rgba(245,130,32,.25);font-weight:800;font-size:.82rem}
  .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:999px;text-decoration:none;font-weight:900;border:1px solid rgba(0,0,0,.12);background:#fff;color:#111}
  .btn:hover{border-color:rgba(245,130,32,.35)}
  .btn-primary{background:linear-gradient(135deg,#F58220,#FF9A3D);border-color:transparent;color:#111}
  .btn-danger{background:#fff;border-color:rgba(220,38,38,.25);color:#b91c1c}
  .btn-danger:hover{border-color:rgba(220,38,38,.55)}
  .search{display:flex;gap:10px;align-items:center}
  .input{padding:10px 12px;border-radius:12px;border:1px solid rgba(0,0,0,.14);outline:none;min-width:260px}
  .input:focus{border-color:rgba(245,130,32,.55);box-shadow:0 0 0 4px rgba(245,130,32,.16)}
  @media(max-width:640px){ .input{min-width:0;width:100%} }
</style>

<div class="wrap">
  <div class="top">
    <div>
      <h1 class="title" style="margin:0;">Pesan Masuk</h1>
      <div class="muted">Semua pesan dari halaman kontak.</div>
    </div>

    <form class="search" method="GET" action="{{ route('admin.pesan.index') }}">
      <input class="input" name="q" value="{{ $q }}" placeholder="Cari nama/email/subjek...">
      <button class="btn btn-primary" type="submit">Cari</button>
    </form>
  </div>

  @if(session('success'))
    <div style="margin-bottom:12px;padding:12px 14px;border-radius:12px;background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.25);font-weight:800;">
      {{ session('success') }}
    </div>
  @endif

  <div class="card">
    <div class="head">
      <div class="muted">Total: <span class="badge">{{ $pesan->total() }}</span></div>
      <div class="muted">Terbaru di atas</div>
    </div>

    <div style="overflow:auto;">
      <table>
        <thead>
          <tr>
            <th>Pengirim</th>
            <th>Subjek</th>
            <th>Pesan (ringkas)</th>
            <th>Tanggal</th>
            <th style="width:180px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pesan as $item)
            <tr>
              <td>
                <div style="font-weight:900;">{{ $item->nama }}</div>
                <div class="muted">{{ $item->email }}</div>
                @if($item->hp)<div class="muted">WA: {{ $item->hp }}</div>@endif
              </td>
              <td>
                <div style="font-weight:900;">
                  {{ $item->subjek ?: '—' }}
                </div>
              </td>
              <td class="muted">
                {{ \Illuminate\Support\Str::limit($item->pesan, 90) }}
              </td>
              <td class="muted">
                {{ $item->created_at->format('d M Y, H:i') }}
              </td>
              <td>
                <a class="btn" href="{{ route('admin.pesan.show', $item->id) }}">Lihat</a>

                <form action="{{ route('admin.pesan.destroy', $item->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" onclick="return confirm('Hapus pesan ini?')" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="muted" style="text-align:center;padding:22px;">
                Belum ada pesan masuk.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div style="margin-top:14px;">
    {{ $pesan->links() }}
  </div>
</div>
@endsection
