@extends('admin.layouts.app')

@section('content')
<style>
:root{
  --orange:#F58220;
  --orange2:#FF9A3D;
  --black:#0F1115;
  --text:#10131A;
  --muted:#667085;
  --bg:#FFFFFF;
  --soft:#F6F7FB;
  --line: rgba(16,19,26,.10);
  --r-xl:28px;
  --r-lg:22px;
  --r-md:16px;
  --shadow-soft: 0 10px 28px rgba(0,0,0,.10);
  --ease: cubic-bezier(.4,0,.2,1);
}

.admin-wrap{
  max-width: 1280px;
  margin: 0 auto;
  padding: 18px 18px 30px;
}

.topbar{
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap:12px;
  margin-bottom: 14px;
}
.h-title{
  margin:0;
  font-weight: 950;
  letter-spacing: -.6px;
  font-size: clamp(1.35rem, 2.2vw, 1.8rem);
  color: var(--text);
}
.h-sub{
  margin:6px 0 0;
  color: var(--muted);
  line-height: 1.7;
}
.top-actions{
  display:flex; gap:10px; flex-wrap:wrap;
}
.btnx{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  padding: 12px 14px;
  border-radius: 999px;
  border: 1px solid rgba(16,19,26,.12);
  background:#fff;
  text-decoration:none;
  color: var(--text);
  font-weight: 900;
  transition: transform .25s var(--ease), border-color .25s var(--ease), box-shadow .25s var(--ease);
}
.btnx:hover{ transform: translateY(-2px); border-color: rgba(245,130,32,.30); box-shadow: 0 16px 40px rgba(0,0,0,.10); }
.btnx-primary{
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  border-color: transparent;
  color: #151922;
  box-shadow: 0 14px 30px rgba(245,130,32,.18);
}
.btnx-primary:hover{ box-shadow: 0 18px 40px rgba(245,130,32,.26); }

.grid{
  display:grid;
  grid-template-columns: 1.2fr .8fr;
  gap: 14px;
}
@media(max-width: 980px){ .grid{ grid-template-columns: 1fr; } }

.cards{
  display:grid;
  grid-template-columns: repeat(3, minmax(0,1fr));
  gap: 12px;
}
@media(max-width: 900px){ .cards{ grid-template-columns: 1fr; } }

.card{
  background:#fff;
  border: 1px solid var(--line);
  border-radius: var(--r-xl);
  box-shadow: var(--shadow-soft);
  padding: 16px;
  overflow:hidden;
}
.kpi{
  display:flex;
  justify-content:space-between;
  align-items:flex-start;
  gap: 12px;
}
.kpi h4{
  margin:0 0 6px;
  color: var(--muted);
  letter-spacing: 1px;
  text-transform: uppercase;
  font-size: .85rem;
  font-weight: 900;
}
.kpi .num{
  margin:0;
  font-size: 2.15rem;
  font-weight: 950;
  letter-spacing: -1px;
  color: var(--text);
}
.badge{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding: 8px 12px;
  border-radius: 999px;
  font-weight: 900;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.18);
  color: #151922;
  white-space:nowrap;
}
.ic{
  width:44px;height:44px;border-radius: 16px;
  display:grid;place-items:center;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.18);
}
.ic svg{ width:22px;height:22px; fill:none; stroke: var(--orange); stroke-width: 2; }

.section-title{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  margin-bottom: 10px;
}
.section-title h3{
  margin:0;
  font-weight: 950;
  letter-spacing: -.3px;
  font-size: 1.1rem;
}
.small{
  font-size: .9rem;
  color: var(--muted);
  font-weight: 800;
}

.table{
  width:100%;
  border-collapse: collapse;
  overflow:hidden;
  border-radius: 16px;
  border: 1px solid rgba(16,19,26,.10);
}
.table th, .table td{
  padding: 12px 12px;
  text-align:left;
  border-bottom: 1px solid rgba(16,19,26,.08);
}
.table th{
  font-size: .82rem;
  letter-spacing: 1px;
  text-transform: uppercase;
  font-weight: 950;
  color: rgba(16,19,26,.65);
  background: rgba(245,130,32,.06);
}
.table td{
  font-weight: 800;
  color: var(--text);
  vertical-align: top;
}
.table tr:last-child td{ border-bottom: none; }
.muted{ color: var(--muted); font-weight: 800; }

.thumb{
  width: 54px;
  height: 40px;
  object-fit: cover;
  border-radius: 12px;
  border: 1px solid rgba(16,19,26,.12);
  background:#eef1f6;
}

.twocol{
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
@media(max-width: 640px){ .twocol{ grid-template-columns: 1fr; } }

.canvas-wrap{
  position: relative;
  height: 260px;
}
canvas{ width:100% !important; height:100% !important; }
.note{
  margin-top:10px;
  color: var(--muted);
  font-weight: 800;
  line-height: 1.7;
}
</style>

<div class="admin-wrap">
  <div class="topbar">
    <div>
      <h2 class="h-title">Dashboard Admin</h2>
      <p class="h-sub">Ringkasan data Berita, Galeri, dan Pesan/Aspirasi yang masuk.</p>
    </div>

    <div class="top-actions">
      <a class="btnx" href="{{ route('berita') ?? '#' }}">
        {{-- icon --}}
        <svg viewBox="0 0 24 24" width="18" height="18" style="fill:none;stroke:currentColor;stroke-width:2">
          <path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"></path>
          <path d="M8 7h8M8 11h8M8 15h6"></path>
        </svg>
        Lihat Berita (User)
      </a>

      <a class="btnx btnx-primary" href="{{ route('admin.berita.index') }}">
        <svg viewBox="0 0 24 24" width="18" height="18" style="fill:none;stroke:currentColor;stroke-width:2">
          <path d="M12 5v14M5 12h14"></path>
        </svg>
        Kelola Berita
      </a>
    </div>
  </div>

  {{-- KPI cards --}}
  <div class="cards" style="margin-bottom:12px;">
    <div class="card">
      <div class="kpi">
        <div>
          <h4>Total Berita</h4>
          <p class="num">{{ number_format($totalBerita) }}</p>
          <span class="badge">Data dari tabel <b>beritas</b></span>
        </div>
        <div class="ic" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"></path>
            <path d="M8 7h8M8 11h8M8 15h6"></path>
          </svg>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="kpi">
        <div>
          <h4>Total Galeri</h4>
          <p class="num">{{ number_format($totalGaleri) }}</p>
          <span class="badge">Data dari tabel <b>galeris</b></span>
        </div>
        <div class="ic" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path d="M4 6h16v12H4z"></path>
            <path d="M8 10l2 2 3-3 5 5"></path>
          </svg>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="kpi">
        <div>
          <h4>Pesan Masuk</h4>
          <p class="num">{{ number_format($totalKontak) }}</p>
          <span class="badge">Data dari tabel <b>contacts</b></span>
        </div>
        <div class="ic" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path d="M4 6h16v12H4z"></path>
            <path d="M4 7l8 6 8-6"></path>
          </svg>
        </div>
      </div>
    </div>
  </div>

  <div class="grid">
    {{-- Left: chart + latest tables --}}
    <div class="card">
      <div class="section-title">
        <h3>Aktivitas 7 Hari Terakhir</h3>
        <div class="small">Berita • Galeri • Pesan</div>
      </div>

      <div class="canvas-wrap">
        <canvas id="trendChart"></canvas>
      </div>

      <div class="note">
        Grafik ini menghitung jumlah data yang dibuat per hari (berdasarkan <span class="muted">created_at</span>).
      </div>

      <div style="height:12px"></div>

      <div class="twocol">
        {{-- Latest Berita --}}
        <div>
          <div class="section-title">
            <h3>Berita Terbaru</h3>
            <a class="small" href="{{ route('admin.berita.index') }}">Kelola</a>
          </div>

          <table class="table">
            <thead>
              <tr>
                <th>Judul</th>
                <th style="width:110px;">Tanggal</th>
              </tr>
            </thead>
            <tbody>
              @forelse($latestBerita as $b)
                <tr>
                  <td>
                    {{ \Illuminate\Support\Str::limit($b->judul, 46) }}
                    <div class="muted" style="margin-top:4px;">
                      {{ \Illuminate\Support\Str::limit(strip_tags($b->ringkas), 60) }}
                    </div>
                  </td>
                  <td class="muted">{{ optional($b->created_at)->format('d M Y') }}</td>
                </tr>
              @empty
                <tr><td colspan="2" class="muted">Belum ada berita.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Latest Galeri --}}
        <div>
          <div class="section-title">
            <h3>Galeri Terbaru</h3>
            <a class="small" href="{{ route('admin.galeri.index') }}">Kelola</a>
          </div>

          <table class="table">
            <thead>
              <tr>
                <th>Gambar</th>
                <th>Judul</th>
              </tr>
            </thead>
            <tbody>
              @forelse($latestGaleri as $g)
                <tr>
                  <td style="width:70px;">
                    <img
                      class="thumb"
                      src="{{ asset('storage/'.$g->gambar) }}"
                      alt="{{ $g->judul }}"
                      onerror="this.onerror=null;this.src='{{ asset('foto/news-default.jpg') }}';"
                    >
                  </td>
                  <td>
                    {{ \Illuminate\Support\Str::limit($g->judul, 42) }}
                    <div class="muted" style="margin-top:4px;">
                      {{ \Illuminate\Support\Str::limit(strip_tags($g->deskripsi ?? ''), 56) }}
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="2" class="muted">Belum ada galeri.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- Right: latest contacts --}}
    <div class="card">
      <div class="section-title">
        <h3>Pesan/Aspirasi Terbaru</h3>
        <a class="small" href="{{ route('admin.pesan.index') }}">Lihat semua</a>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Pengirim</th>
            <th style="width:110px;">Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @forelse($latestKontak as $c)
            <tr>
              <td>
                {{ \Illuminate\Support\Str::limit($c->nama, 26) }}
                <div class="muted" style="margin-top:4px;">
                  {{ \Illuminate\Support\Str::limit($c->subjek ?: 'Aspirasi', 34) }}
                  • {{ \Illuminate\Support\Str::limit(strip_tags($c->pesan), 54) }}
                </div>
              </td>
              <td class="muted">{{ optional($c->created_at)->format('d M Y') }}</td>
            </tr>
          @empty
            <tr><td colspan="2" class="muted">Belum ada pesan masuk.</td></tr>
          @endforelse
        </tbody>
      </table>

      <div class="note">
        Pesan disimpan di tabel <b>contacts</b>. Admin bisa lihat detail & hapus dari menu Pesan.
      </div>
    </div>
  </div>
</div>

<script>
/**
 * Simple chart (no library)
 * Draws 3 lines: berita, galeri, kontak (7 days)
 */
document.addEventListener('DOMContentLoaded', () => {
  const labels = @json($labels);
  const berita = @json($beritaSeries);
  const galeri = @json($galeriSeries);
  const kontak = @json($kontakSeries);

  const canvas = document.getElementById('trendChart');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');

  function resize(){
    const parent = canvas.parentElement;
    canvas.width = parent.clientWidth;
    canvas.height = parent.clientHeight;
    draw();
  }

  function maxVal(){
    return Math.max(1, ...berita, ...galeri, ...kontak);
  }

  function drawGrid(pad, w, h){
    ctx.globalAlpha = 1;
    ctx.lineWidth = 1;

    const rows = 4;
    for(let i=0;i<=rows;i++){
      const y = pad + (h - pad*2) * (i/rows);
      ctx.strokeStyle = 'rgba(16,19,26,.10)';
      ctx.beginPath();
      ctx.moveTo(pad, y);
      ctx.lineTo(w - pad, y);
      ctx.stroke();
    }
  }

  function drawLine(series, pad, w, h, stroke){
    const m = maxVal();
    const n = series.length;

    ctx.strokeStyle = stroke; // fallback, browser will take it
    ctx.lineWidth = 2.5;
    ctx.beginPath();

    series.forEach((v, i) => {
      const x = pad + (w - pad*2) * (i/(n-1));
      const y = (h - pad) - (h - pad*2) * (v/m);
      if(i === 0) ctx.moveTo(x, y);
      else ctx.lineTo(x, y);
    });
    ctx.stroke();

    // dots
    ctx.fillStyle = stroke;
    series.forEach((v, i) => {
      const x = pad + (w - pad*2) * (i/(n-1));
      const y = (h - pad) - (h - pad*2) * (v/m);
      ctx.beginPath();
      ctx.arc(x, y, 3.2, 0, Math.PI*2);
      ctx.fill();
    });
  }

  function drawLabels(pad, w, h){
    ctx.font = '800 12px system-ui, -apple-system, Segoe UI, Roboto, Arial';
    ctx.fillStyle = 'rgba(16,19,26,.55)';
    ctx.textAlign = 'center';
    const n = labels.length;

    labels.forEach((t, i) => {
      const x = pad + (w - pad*2) * (i/(n-1));
      ctx.fillText(t, x, h - 10);
    });
  }

  function drawLegend(pad){
    const items = [
      {label:'Berita', color:'#F58220'},
      {label:'Galeri', color:'#111827'},
      {label:'Pesan',  color:'#FF9A3D'},
    ];

    ctx.font = '900 12px system-ui, -apple-system, Segoe UI, Roboto, Arial';
    ctx.textAlign = 'left';

    let x = pad;
    const y = 18;
    items.forEach(it => {
      ctx.fillStyle = it.color;
      ctx.fillRect(x, y-8, 14, 3);
      x += 20;
      ctx.fillStyle = 'rgba(16,19,26,.72)';
      ctx.fillText(it.label, x, y-4);
      x += ctx.measureText(it.label).width + 18;
    });
  }

  function draw(){
    const w = canvas.width;
    const h = canvas.height;
    const pad = 18;

    ctx.clearRect(0,0,w,h);
    drawGrid(pad, w, h);
    drawLegend(pad);

    // Lines (no explicit palette requested by you, but consistent accent is useful)
    drawLine(berita, pad, w, h, '#F58220');
    drawLine(galeri, pad, w, h, '#111827');
    drawLine(kontak, pad, w, h, '#FF9A3D');

    drawLabels(pad, w, h);
  }

  window.addEventListener('resize', resize);
  resize();
});
</script>
@endsection
