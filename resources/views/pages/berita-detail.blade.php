
@extends('layouts.app')
@section('title', 'Berita & Informasi')

@section('content')
<style>
/* ==========================================================
   NEWS DETAIL — Premium Pro (No external CSS / icons via SVG)
========================================================== */
:root{
  --orange:#F58220;
  --orange2:#FF9A3D;

  --bg:#0b0f17;
  --bg2:#0f172a;

  --text:#0f172a;
  --muted:#667085;

  --soft:#f4f6fb;
  --card:#ffffff;
  --line: rgba(15,23,42,.10);

  --r-xl: 26px;
  --r-lg: 18px;
  --shadow: 0 22px 60px rgba(0,0,0,.14);
  --shadow2: 0 14px 36px rgba(0,0,0,.10);
  --ease: cubic-bezier(.4,0,.2,1);
}

*{ box-sizing:border-box; }
.detail-container{ max-width: 980px; margin: 0 auto; padding: 0 18px; }
.small{ font-size:.92rem; color: var(--muted); }

/* HERO */
.detail-hero{
  position:relative;
  overflow:hidden;
  padding: 92px 0 48px;
  background:
    radial-gradient(1100px 560px at 18% 30%, rgba(245,130,32,.26), transparent 58%),
    radial-gradient(900px 520px at 82% 26%, rgba(245,130,32,.14), transparent 60%),
    linear-gradient(180deg, var(--bg) 0%, var(--bg2) 100%);
  color:#fff;
}
.detail-hero::before{
  content:"";
  position:absolute;
  inset:-140px;
  background: radial-gradient(circle at 40% 0%, rgba(255,255,255,.12), transparent 55%);
  pointer-events:none;
}
.detail-hero::after{
  content:"";
  position:absolute;
  inset:0;
  background: linear-gradient(90deg, rgba(0,0,0,0) 0%, rgba(0,0,0,.10) 52%, rgba(0,0,0,0) 100%);
  pointer-events:none;
}

.hero-inner{ position:relative; z-index:1; }

.kicker{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 14px;border-radius:999px;
  background: rgba(245,130,32,.14);
  border: 1px solid rgba(245,130,32,.28);
  color: rgba(255,255,255,.92);
  font-weight: 900;letter-spacing:.8px;text-transform:uppercase;font-size:.82rem;
}
.kicker .dot{
  width:10px;height:10px;border-radius:50%;
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  box-shadow: 0 0 0 5px rgba(245,130,32,.12);
}

.detail-title{
  margin: 14px 0 10px;
  font-weight: 950;
  letter-spacing: -1.0px;
  font-size: clamp(1.65rem, 3.2vw, 2.75rem);
  line-height: 1.12;
}

.meta{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin-top: 12px;
}
.pill{
  display:inline-flex;align-items:center;gap:8px;
  padding:10px 12px;border-radius:999px;
  background: rgba(255,255,255,.10);
  border: 1px solid rgba(255,255,255,.16);
  color: rgba(255,255,255,.92);
  font-weight: 900;
  backdrop-filter: blur(10px);
}
.pill svg{ width:18px;height:18px; fill:none; stroke: var(--orange); stroke-width:2; }

/* CONTENT WRAP */
.wrap{ background: var(--soft); padding: 18px 0 86px; }

/* CARD */
.card{
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: var(--r-xl);
  box-shadow: var(--shadow);
  overflow:hidden;
}

/* cover + overlay */
.cover{
  position:relative;
  height: 440px;
  background: linear-gradient(135deg, #0f1115 0%, #151922 100%);
}
.cover img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}
.cover::after{
  content:"";
  position:absolute;
  inset:0;
  background: linear-gradient(180deg, rgba(0,0,0,.15) 0%, rgba(0,0,0,.25) 58%, rgba(0,0,0,.55) 100%);
  pointer-events:none;
}

/* floating reading toolbar */
.top-actions{
  position:absolute;
  left: 18px;
  right: 18px;
  bottom: 16px;
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  align-items:center;
  justify-content:space-between;
  z-index:2;
}
.breadcrumb{
  display:flex;
  gap:10px;
  align-items:center;
  flex-wrap:wrap;
}
.bcrumb{
  display:inline-flex;
  gap:8px;
  align-items:center;
  padding:10px 12px;
  border-radius:999px;
  background: rgba(255,255,255,.10);
  border: 1px solid rgba(255,255,255,.18);
  color: rgba(255,255,255,.92);
  font-weight: 900;
  backdrop-filter: blur(10px);
}
.bcrumb svg{ width:18px;height:18px; fill:none; stroke:#fff; stroke-width:2; opacity:.92; }
.bcrumb a{ color: rgba(255,255,255,.92); text-decoration:none; }
.bcrumb a:hover{ color:#fff; text-decoration: underline; }

.toolbar{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  justify-content:flex-end;
}
.tbtn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  padding: 10px 12px;
  border-radius: 999px;
  border: 1px solid rgba(255,255,255,.20);
  background: rgba(255,255,255,.10);
  color: rgba(255,255,255,.95);
  font-weight: 950;
  cursor:pointer;
  backdrop-filter: blur(10px);
  transition: transform .18s var(--ease), background .18s var(--ease), border-color .18s var(--ease);
}
.tbtn:hover{
  transform: translateY(-1px);
  background: rgba(255,255,255,.14);
  border-color: rgba(245,130,32,.30);
}
.tbtn svg{ width:18px;height:18px; fill:none; stroke:#fff; stroke-width:2; opacity:.95; }

/* content */
.content{
  padding: 26px;
}
.lead{
  color: var(--muted);
  font-weight: 700;
  line-height: 1.95;
  margin-bottom: 16px;
  font-size: 1.02rem;
}
hr.sep{ border:0; height:1px; background: rgba(15,23,42,.08); margin: 18px 0; }

.prose{
  color: #111827;
  line-height: 1.95;
  font-size: 1.02rem;
}
.prose p{ margin: 0 0 14px; }
.prose h2,.prose h3{
  margin: 22px 0 10px;
  font-weight: 950;
  letter-spacing: -.4px;
  line-height: 1.2;
}
.prose ul, .prose ol{ padding-left: 1.2rem; margin: 0 0 14px; }
.prose li{ margin: 6px 0; }
.prose a{
  color: #0b1220;
  text-decoration:none;
  border-bottom: 1px dashed rgba(245,130,32,.70);
}
.prose a:hover{ color: var(--orange); }

/* bottom actions */
.actions{
  display:flex;
  gap:12px;
  flex-wrap:wrap;
  padding: 0 26px 26px;
}
.btnx{
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  padding: 12px 14px;
  border-radius: 14px;
  text-decoration:none;
  font-weight: 950;
  border: 1px solid rgba(15,23,42,.12);
  background:#fff;
  min-width: 170px;
  transition: transform .22s var(--ease), box-shadow .22s var(--ease), border-color .22s var(--ease);
}
.btnx:hover{
  transform: translateY(-2px);
  box-shadow: var(--shadow2);
  border-color: rgba(245,130,32,.28);
}
.btnx svg{
  width:18px;height:18px;
  fill:none; stroke: var(--orange);
  stroke-width:2;
}

.btn-primary{
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  border-color: transparent;
  color: #141824;
  box-shadow: 0 14px 30px rgba(245,130,32,.22);
}
.btn-primary svg{ stroke:#141824; }
.btn-primary:hover{ box-shadow:0 18px 42px rgba(245,130,32,.30) }

/* reading mode (optional) */
.reading{
  background: #fff !important;
}
.reading .wrap{ background: #fff; }
.reading .card{ box-shadow:none; border-color: rgba(15,23,42,.10); }
.reading .cover{ height: 260px; }
.reading .cover::after{ background: linear-gradient(180deg, rgba(0,0,0,.08), rgba(0,0,0,.45)); }

/* print */
@media print{
  .detail-hero{ display:none !important; }
  .wrap{ background:#fff !important; padding:0 !important; }
  .card{ box-shadow:none !important; border:0 !important; }
  .cover{ height: 240px; }
  .top-actions, .actions{ display:none !important; }
}

/* mobile */
@media (max-width: 820px){
  .detail-hero{ padding: 80px 0 42px; }
  .cover{ height: 320px; }
  .content{ padding: 20px; }
  .actions{ padding: 0 20px 20px; }
  .btnx{ width:100%; min-width:0; }
  .top-actions{
    left: 14px; right: 14px;
    gap: 10px;
  }
  .toolbar{ width:100%; justify-content:stretch; }
  .tbtn{ flex:1; }
}
@media (max-width: 420px){
  .cover{ height: 260px; }
  .kicker{ font-size:.78rem; }
}
</style>

<section class="detail-hero">
  <div class="detail-container hero-inner">
    <div class="kicker"><span class="dot"></span> Detail Berita</div>
    <h1 class="detail-title">{{ e($beritum->judul) }}</h1>

    <div class="meta" aria-label="Meta berita">
      <span class="pill">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M8 3v3M16 3v3"></path>
          <path d="M4 7h16"></path>
          <path d="M5 7v14h14V7"></path>
        </svg>
        {{ $beritum->created_at?->format('d M Y') }}
      </span>

      <span class="pill">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 6v6l4 2"></path>
          <path d="M12 22a10 10 0 1 0-10-10 10 10 0 0 0 10 10z"></path>
        </svg>
        {{ $beritum->created_at?->format('H:i') }}
      </span>
    </div>
  </div>
</section>

<section class="wrap">
  <div class="detail-container">
    <article class="card">
      <div class="cover">
        @if($beritum->foto)
          <img src="{{ asset('storage/'.$beritum->foto) }}"
               alt="{{ e($beritum->judul) }}"
               loading="lazy"
               onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;1200&quot; height=&quot;700&quot; viewBox=&quot;0 0 1200 700&quot;><defs><linearGradient id=&quot;g&quot; x1=&quot;0&quot; y1=&quot;0&quot; x2=&quot;1&quot; y2=&quot;1&quot;><stop offset=&quot;0&quot; stop-color=&quot;%230F1115&quot;/><stop offset=&quot;1&quot; stop-color=&quot;%23151922&quot;/></linearGradient></defs><rect width=&quot;1200&quot; height=&quot;700&quot; fill=&quot;url(%23g)&quot;/><text x=&quot;50%&quot; y=&quot;50%&quot; fill=&quot;%23ffffff&quot; font-family=&quot;Arial&quot; font-size=&quot;34&quot; text-anchor=&quot;middle&quot; dy=&quot;.3em&quot; opacity=&quot;.85&quot;>Berita</text></svg>';"
          >
        @else
          <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='1200' height='700' viewBox='0 0 1200 700'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='%230F1115'/><stop offset='1' stop-color='%23151922'/></linearGradient></defs><rect width='1200' height='700' fill='url(%23g)'/><text x='50%25' y='50%25' fill='white' font-family='Arial' font-size='34' text-anchor='middle' dy='.3em' opacity='.85'>Berita</text></svg>"
               alt="Berita"
               loading="lazy">
        @endif

        {{-- floating actions on image --}}
        <div class="top-actions">
          <div class="breadcrumb">
            <div class="bcrumb">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 12l9-9 9 9"></path>
                <path d="M9 21V9h6v12"></path>
              </svg>
              <a href="{{ url('/') }}">Beranda</a>
            </div>
            <div class="bcrumb">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 5h16v14H4z"></path>
                <path d="M7 8h10M7 12h10M7 16h7"></path>
              </svg>
              <a href="{{ route('berita') }}">Berita</a>
            </div>
          </div>

          <div class="toolbar">
            <button class="tbtn" type="button" onclick="toggleReading()">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"></path>
                <path d="M6 17h14"></path>
              </svg>
              Mode Baca
            </button>
            <button class="tbtn" type="button" onclick="window.print()">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M7 8V3h10v5"></path>
                <path d="M6 17h12v4H6z"></path>
                <path d="M6 12h12a3 3 0 0 1 3 3v2H3v-2a3 3 0 0 1 3-3z"></path>
              </svg>
              Cetak
            </button>
          </div>
        </div>
      </div>

      <div class="content">
        @if(!empty($beritum->ringkas))
          <p class="lead">{{ $beritum->ringkas }}</p>
          <hr class="sep">
        @endif

        <div class="prose">
          {!! nl2br(e($beritum->ringkas ?? '')) !!}
        </div>
      </div>

      <div class="actions">
        <a class="btnx" href="{{ route('berita') }}">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M15 18l-6-6 6-6"></path>
          </svg>
          Kembali
        </a>

        <button class="btnx btn-primary" type="button" onclick="window.print()">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M7 8V3h10v5"></path>
            <path d="M6 17h12v4H6z"></path>
            <path d="M6 12h12a3 3 0 0 1 3 3v2H3v-2a3 3 0 0 1 3-3z"></path>
          </svg>
          Cetak
        </button>
      </div>
    </article>
  </div>
</section>

<script>
function toggleReading(){
  document.documentElement.classList.toggle('reading');
}
</script>
@endsection
