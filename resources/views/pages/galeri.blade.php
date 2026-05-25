@extends('layouts.app')

@section('title', 'Galeri — H. Abdullah M.Pd.')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
/* ==========================================================
   GALLERY — Modern • Minimal • Luxe (B/W/Orange)
   Features:
   - Sticky toolbar (search/filter/sort)
   - Skeleton image loading
   - Lightbox modal (caption + actions)
   - Mobile-first grid (2/3/4 cols)
========================================================== */
:root{
  --orange:#F58220;
  --orange2:#FF9A3D;

  --ink:#0B0F18;
  --black:#0F1115;
  --muted:#6B7280;

  --bg:#FFFFFF;
  --soft:#F6F7FB;
  --card:#FFFFFF;
  --line: rgba(16,19,26,.10);

  --radius-xl: 26px;
  --radius-lg: 20px;
  --radius-md: 16px;

  --shadow: 0 18px 45px rgba(0,0,0,.12);
  --shadow-soft: 0 10px 26px rgba(0,0,0,.08);

  --ease: cubic-bezier(.4,0,.2,1);
}

*{ box-sizing:border-box; }
html,body{ height:100%; }
body{
  font-family: 'Inter', sans-serif;
  color: var(--ink);
  background: var(--soft);
}

/* ===== Page background ===== */
.gal-wrap{
  background:
    radial-gradient(1200px 540px at 18% -10%, rgba(245,130,32,.14), transparent 58%),
    radial-gradient(1000px 560px at 92% 0%, rgba(255,154,61,.10), transparent 58%),
    var(--soft);
  padding: 34px 0 86px;
}

.gal-container{
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 18px;
}

/* ===== Hero ===== */
.gal-hero{
  position:relative;
  background: rgba(255,255,255,.86);
  border: 1px solid var(--line);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-soft);
  padding: 18px;
  backdrop-filter: blur(10px);
  overflow:hidden;
}
.gal-hero::before{
  content:"";
  position:absolute;
  inset:-2px;
  background: linear-gradient(135deg, rgba(245,130,32,.18), rgba(255,154,61,.10), transparent 55%);
  opacity:.55;
  pointer-events:none;
  mask: linear-gradient(#000, transparent 65%);
}

.gal-header{
  position:relative;
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap: 14px;
}
.gal-left{ max-width: 820px; }

.gal-kicker{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding: 10px 14px;
  border-radius: 999px;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.22);
  color: var(--black);
  font-weight: 900;
  letter-spacing: .6px;
  font-size: .84rem;
  text-transform: uppercase;
}
.gal-kicker .dot{
  width:10px; height:10px;
  border-radius:50%;
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  box-shadow: 0 0 0 5px rgba(245,130,32,.10);
}

.gal-title{
  margin: 10px 0 8px;
  font-weight: 900;
  letter-spacing: -0.9px;
  font-size: clamp(1.75rem, 2.8vw, 2.55rem);
  color: var(--black);
}
.gal-sub{
  margin:0;
  color: var(--muted);
  line-height: 1.85;
  max-width: 72ch;
}

/* Meta pill */
.gal-meta{
  display:flex;
  gap: 10px;
  flex-wrap: wrap;
  justify-content:flex-end;
  align-items:center;
}
.meta-pill{
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding: 12px 14px;
  border-radius: 16px;
  background: rgba(255,255,255,.92);
  border: 1px solid var(--line);
  box-shadow: var(--shadow-soft);
  font-weight: 900;
  color: var(--black);
  white-space: nowrap;
}
.meta-pill b{ color: var(--orange); }

/* ===== Sticky toolbar ===== */
.gal-tools-wrap{
  position: sticky;
  top: 10px;
  z-index: 20;
  margin-top: 14px;
}
.gal-tools{
  display:flex;
  gap: 10px;
  flex-wrap: wrap;
  align-items:center;
  padding: 12px;
  border-radius: var(--radius-lg);
  background: rgba(255,255,255,.78);
  border: 1px solid var(--line);
  box-shadow: var(--shadow-soft);
  backdrop-filter: blur(12px);
}
.tool{
  flex: 1 1 240px;
  min-width: 180px;
  display:flex;
  align-items:center;
  gap: 10px;
  padding: 12px 14px;
  border-radius: 16px;
  background:#fff;
  border: 1px solid var(--line);
  box-shadow: 0 8px 20px rgba(0,0,0,.06);
}
.tool svg{ width:18px; height:18px; color: rgba(15,17,21,.65); }
.tool input, .tool select{
  width:100%;
  border:0;
  outline:none;
  background:transparent;
  font-weight: 750;
  color: var(--black);
}
.tool input::placeholder{ color: rgba(107,114,128,.9); font-weight: 650; }
.tool select{ appearance:none; cursor:pointer; }

/* Tiny action */
.tool-mini{
  flex: 0 0 auto;
  min-width: unset;
  padding: 0;
  background: transparent;
  border: 0;
  box-shadow: none;
}
.reset-btn{
  display:inline-flex;
  align-items:center;
  gap: 10px;
  padding: 12px 14px;
  border-radius: 16px;
  background:#fff;
  border: 1px solid var(--line);
  box-shadow: 0 8px 20px rgba(0,0,0,.06);
  cursor:pointer;
  font-weight: 900;
  color: rgba(15,17,21,.9);
  transition: transform .25s var(--ease), border-color .25s var(--ease);
}
.reset-btn:hover{ transform: translateY(-2px); border-color: rgba(245,130,32,.35); }
.reset-btn svg{ width:18px; height:18px; }

/* ===== Grid ===== */
.gal-grid{
  margin-top: 16px;
  display:grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
  align-items: stretch;
}
@media (min-width: 720px){
  .gal-grid{ grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
}
@media (min-width: 1024px){
  .gal-grid{ grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
}

/* ===== Card ===== */
.gcard{
  background: var(--card);
  border: 1px solid var(--line);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-soft);
  overflow:hidden;
  display:flex;
  flex-direction:column;
  transition: transform .28s var(--ease), box-shadow .28s var(--ease), border-color .28s var(--ease);
  position:relative;
}
.gcard::after{
  content:"";
  position:absolute;
  inset:0;
  pointer-events:none;
  opacity:0;
  transition: opacity .28s var(--ease);
  background: radial-gradient(500px 260px at 20% 0%, rgba(245,130,32,.18), transparent 60%);
}
.gcard:hover{
  transform: translateY(-6px);
  box-shadow: var(--shadow);
  border-color: rgba(245,130,32,.30);
}
.gcard:hover::after{ opacity:1; }

/* ===== Image box + skeleton ===== */
.gimg-wrap{
  position:relative;
  width:100%;
  aspect-ratio: 4 / 3;
  overflow:hidden;
  background: linear-gradient(135deg, #0F1115 0%, #171A22 100%);
}
.gimg-skel{
  position:absolute;
  inset:0;
  background:
    linear-gradient(90deg, rgba(255,255,255,.06), rgba(255,255,255,.12), rgba(255,255,255,.06));
  background-size: 220% 100%;
  animation: shimmer 1.2s linear infinite;
}
@keyframes shimmer{
  0%{ background-position: 0% 0; }
  100%{ background-position: 200% 0; }
}
.gimg{
  width:100%;
  height:100%;
  object-fit: cover;
  display:block;
  transform: scale(1.02);
  transition: transform .75s var(--ease), filter .75s var(--ease);
}
.gcard:hover .gimg{
  transform: scale(1.085);
  filter: saturate(1.06) contrast(1.06);
}
.gbadge{
  position:absolute;
  top: 12px;
  left: 12px;
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding: 9px 11px;
  border-radius: 999px;
  background: rgba(255,255,255,.92);
  border: 1px solid rgba(255,255,255,.72);
  font-weight: 900;
  font-size: .78rem;
  color: var(--black);
  backdrop-filter: blur(10px);
}
.gbadge .chip{
  width:10px; height:10px;
  border-radius:50%;
  background: linear-gradient(135deg, var(--orange), var(--orange2));
}

/* ===== Body ===== */
.gbody{
  padding: 12px 12px 14px;
  display:flex;
  flex-direction:column;
  gap: 8px;
  position:relative;
  z-index: 1;
}
.gtitle{
  margin:0;
  font-weight: 900;
  letter-spacing: -.3px;
  color: var(--black);
  font-size: .98rem;
  line-height: 1.35;
  display:-webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow:hidden;
}
.gdesc{
  margin:0;
  color: var(--muted);
  line-height: 1.65;
  font-size: .90rem;
  display:-webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow:hidden;
}

/* ===== Actions ===== */
.gactions{
  margin-top:auto;
  padding-top: 8px;
  display:flex;
  gap: 8px;
}
.gbtn{
  flex: 1 1 auto;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  padding: 11px 12px;
  border-radius: 999px;
  border: 1px solid transparent;
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  color: #151922;
  font-weight: 900;
  text-decoration:none;
  cursor:pointer;
  box-shadow: 0 14px 30px rgba(245,130,32,.20);
  transition: transform .25s var(--ease), box-shadow .25s var(--ease);
  user-select:none;
}
.gbtn:hover{
  transform: translateY(-2px);
  box-shadow: 0 18px 40px rgba(245,130,32,.28);
}
.gbtn svg{ width:18px; height:18px; }

.gbtn-ghost{
  flex: 0 0 auto;
  width: 44px;
  padding: 0;
  display:inline-grid;
  place-items:center;
  border-radius: 999px;
  background: #fff;
  border: 1px solid var(--line);
  box-shadow: 0 10px 22px rgba(0,0,0,.06);
  transition: transform .25s var(--ease), border-color .25s var(--ease);
}
.gbtn-ghost:hover{
  transform: translateY(-2px);
  border-color: rgba(245,130,32,.35);
}
.gbtn-ghost svg{ width:18px; height:18px; color: rgba(15,17,21,.85); }

/* ===== Empty states ===== */
.gempty{
  background:#fff;
  border: 1px solid var(--line);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-soft);
  padding: 44px 18px;
  text-align:center;
  margin-top: 16px;
}
.gempty h4{ margin:0 0 10px; font-weight: 900; color: var(--black); }
.gempty p{ margin:0; color: var(--muted); line-height: 1.7; }

/* ===== Modal / Lightbox ===== */
.gmodal{
  position: fixed;
  inset: 0;
  background: rgba(15,17,21,.70);
  display:none;
  align-items:center;
  justify-content:center;
  padding: 16px;
  z-index: 9999;
}
.gmodal[aria-hidden="false"]{ display:flex; }

.gmodal-dialog{
  width: min(1040px, 100%);
  border-radius: var(--radius-xl);
  overflow:hidden;
  border: 1px solid rgba(255,255,255,.16);
  box-shadow: var(--shadow);
  background: #0F1115;
}
.gmodal-top{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap: 10px;
  padding: 12px 12px;
  border-bottom: 1px solid rgba(255,255,255,.10);
  background: rgba(15,17,21,.75);
  backdrop-filter: blur(10px);
}
.gmodal-title{
  margin:0;
  font-weight: 900;
  color: #fff;
  font-size: 1rem;
  line-height: 1.25;
  display:-webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow:hidden;
}
.gmodal-actions{
  display:flex;
  align-items:center;
  gap: 8px;
}
.gmodal-a{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  height: 40px;
  padding: 0 12px;
  border-radius: 999px;
  border: 1px solid rgba(255,255,255,.16);
  background: rgba(255,255,255,.06);
  color: #fff;
  text-decoration:none;
  font-weight: 900;
  cursor:pointer;
  transition: transform .25s var(--ease), background .25s var(--ease), border-color .25s var(--ease);
}
.gmodal-a:hover{
  transform: translateY(-1px);
  background: rgba(255,255,255,.10);
  border-color: rgba(245,130,32,.35);
}
.gmodal-a svg{ width:18px; height:18px; }

.gmodal-close{
  width:40px; height:40px;
  border-radius: 999px;
  border: 1px solid rgba(255,255,255,.16);
  background: rgba(255,255,255,.06);
  cursor:pointer;
  display:grid;
  place-items:center;
  transition: transform .25s var(--ease), border-color .25s var(--ease);
}
.gmodal-close:hover{
  transform: translateY(-1px);
  border-color: rgba(245,130,32,.35);
}
.gmodal-close svg{ width:18px; height:18px; color:#fff; }

.gmodal-body{
  display:grid;
  place-items:center;
  padding: 0;
}
.gmodal-body img{
  width:100%;
  height:auto;
  max-height: 78vh;
  object-fit: contain;
  display:block;
}
.gmodal-cap{
  padding: 12px 14px 14px;
  background: rgba(15,17,21,.92);
  border-top: 1px solid rgba(255,255,255,.10);
  color: rgba(255,255,255,.88);
  line-height: 1.7;
  font-size: .95rem;
}
.gmodal-cap b{ color: #fff; }

/* ===== Responsive header ===== */
@media (max-width: 720px){
  .gal-header{ flex-direction:column; align-items:flex-start; }
  .gal-meta{ justify-content:flex-start; }
}

/* Reduce motion */
@media (prefers-reduced-motion: reduce){
  .gcard, .gimg, .gbtn, .gbtn-ghost, .gmodal-a, .reset-btn{ transition:none !important; }
  .gimg-skel{ animation:none !important; }
}
</style>
@endpush

@section('content')
@php
  $total = is_countable($galeris ?? null) ? count($galeris) : 0;

  $categories = collect($galeris ?? [])
    ->map(fn($g) => $g->kategori ?? null)
    ->filter()
    ->unique()
    ->values();
@endphp

<section class="gal-wrap">
  <div class="gal-container">

    {{-- HERO --}}
    <div class="gal-hero">
      <div class="gal-header">
        <div class="gal-left">
          <div class="gal-kicker"><span class="dot"></span> Galeri Kegiatan</div>
          <h1 class="gal-title">Galeri</h1>
          <p class="gal-sub">
            Dokumentasi kegiatan, kunjungan, dan momen penting H. Abdullah M.Pd. 
          </p>
        </div>

        <div class="gal-meta">
          <div class="meta-pill">
            Total: <b>{{ $total }}</b> Foto
          </div>
        </div>
      </div>

      {{-- Sticky Tools --}}
      <div class="gal-tools-wrap">
        <div class="gal-tools" aria-label="Filter galeri">
          <div class="tool" role="search">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.1-5.05a7.3 7.3 0 11-14.6 0 7.3 7.3 0 0114.6 0z"/>
            </svg>
            <input id="galSearch" type="search" placeholder="Cari judul atau deskripsi..." autocomplete="off">
          </div>

          <div class="tool">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 12h12M10 20h4"/>
            </svg>
            <select id="galCategory" aria-label="Filter kategori">
              <option value="">Semua Kategori</option>
              @foreach($categories as $cat)
                <option value="{{ e($cat) }}">{{ e($cat) }}</option>
              @endforeach
            </select>
          </div>

          <div class="tool">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M6 12h12M10 17h4"/>
            </svg>
            <select id="galSort" aria-label="Urutkan">
              <option value="new">Terbaru</option>
              <option value="az">Judul A–Z</option>
              <option value="za">Judul Z–A</option>
            </select>
          </div>

          <div class="tool tool-mini">
            <button type="button" class="reset-btn" id="galReset" aria-label="Reset filter">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 9A8 8 0 006.34 6.34M4 15a8 8 0 0013.66 2.66"/>
              </svg>
              Reset
            </button>
          </div>
        </div>
      </div>
    </div>

    {{-- CONTENT --}}
    @if(empty($galeris) || count($galeris) === 0)
      <div class="gempty">
        <h4>Belum ada foto</h4>
        <p>Konten galeri akan ditambahkan oleh admin.</p>
      </div>
    @else
      <div class="gal-grid" id="galGrid" aria-live="polite">
        @foreach ($galeris as $galeri)
          @php
            $img = asset('storage/'.$galeri->gambar);
            $title = $galeri->judul ?? 'Tanpa Judul';
            $rawDesc = $galeri->deskripsi ?? '-';
            $desc = \Illuminate\Support\Str::limit($rawDesc, 120);
            $cat  = $galeri->kategori ?? '';
            $created = $galeri->created_at ? $galeri->created_at->timestamp : 0; // fallback
          @endphp

          <article class="gcard"
            data-title="{{ e(mb_strtolower($title)) }}"
            data-desc="{{ e(mb_strtolower($rawDesc)) }}"
            data-cat="{{ e($cat) }}"
            data-created="{{ $created }}"
          >
            <div class="gimg-wrap">
              <div class="gimg-skel" aria-hidden="true"></div>
              <img
                class="gimg"
                src="{{ $img }}"
                alt="{{ e($title) }}"
                loading="lazy"
                onload="this.previousElementSibling && (this.previousElementSibling.style.display='none');"
                onerror="this.onerror=null; this.previousElementSibling && (this.previousElementSibling.style.display='none');
                  this.src='data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;900&quot; height=&quot;560&quot; viewBox=&quot;0 0 900 560&quot;><rect width=&quot;900&quot; height=&quot;560&quot; fill=&quot;%230F1115&quot;/><text x=&quot;50%&quot; y=&quot;50%&quot; fill=&quot;%23FFFFFF&quot; font-family=&quot;Arial&quot; font-size=&quot;22&quot; text-anchor=&quot;middle&quot; dy=&quot;.3em&quot;>Gambar tidak tersedia</text></svg>';"
              />
              <div class="gbadge"><span class="chip"></span> Foto</div>
            </div>

            <div class="gbody">
              <h3 class="gtitle">{{ e($title) }}</h3>
              <p class="gdesc">{{ $desc }}</p>

              <div class="gactions">
                <button
                  type="button"
                  class="gbtn"
                  data-preview="{{ $img }}"
                  data-ptitle="{{ e($title) }}"
                  data-pdesc="{{ e($rawDesc) }}"
                >
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  Lihat
                </button>

                <a class="gbtn-ghost" href="{{ $img }}" target="_blank" rel="noopener" aria-label="Buka di tab baru">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7v7m0-7L10 14" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5v14h14" />
                  </svg>
                </a>
              </div>
            </div>
          </article>
        @endforeach
      </div>

      <div class="gempty" id="galEmptyFiltered" style="display:none;">
        <h4>Tidak ada hasil</h4>
        <p>Coba ubah kata kunci, kategori, atau urutan.</p>
      </div>
    @endif

  </div>

  {{-- MODAL --}}
  <div class="gmodal" id="galModal" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="gmodal-dialog" role="document">
      <div class="gmodal-top">
        <h3 class="gmodal-title" id="galModalTitle">Foto</h3>

        <div class="gmodal-actions">
          <a class="gmodal-a" id="galModalOpen" href="#" target="_blank" rel="noopener">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7v7m0-7L10 14" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5v14h14" />
            </svg>
            Tab
          </a>

          <a class="gmodal-a" id="galModalDownload" href="#" download>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 10l5 5 5-5"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15V3"/>
            </svg>
            Unduh
          </a>

          <button class="gmodal-close" type="button" id="galModalClose" aria-label="Tutup">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>
      </div>

      <div class="gmodal-body">
        <img id="galModalImg" src="" alt="">
      </div>

      <div class="gmodal-cap" id="galModalCap">
        <b>Deskripsi:</b> <span id="galModalDesc">-</span>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  const grid = document.getElementById('galGrid');
  const search = document.getElementById('galSearch');
  const cat = document.getElementById('galCategory');
  const sort = document.getElementById('galSort');
  const reset = document.getElementById('galReset');
  const emptyFiltered = document.getElementById('galEmptyFiltered');

  const modal = document.getElementById('galModal');
  const modalImg = document.getElementById('galModalImg');
  const modalTitle = document.getElementById('galModalTitle');
  const modalDesc = document.getElementById('galModalDesc');
  const modalClose = document.getElementById('galModalClose');
  const modalOpen = document.getElementById('galModalOpen');
  const modalDownload = document.getElementById('galModalDownload');

  function normalize(s){ return (s || '').toString().toLowerCase().trim(); }

  function getCards(){
    if(!grid) return [];
    return Array.from(grid.querySelectorAll('.gcard'));
  }

  function applyFilter(){
    if(!grid) return;

    const q = normalize(search?.value);
    const c = (cat?.value || '').trim();

    let shown = 0;
    getCards().forEach(card => {
      const t = card.getAttribute('data-title') || '';
      const d = card.getAttribute('data-desc') || '';
      const k = card.getAttribute('data-cat') || '';

      const matchQ = !q || t.includes(q) || d.includes(q);
      const matchC = !c || k === c;

      const ok = matchQ && matchC;
      card.style.display = ok ? '' : 'none';
      if(ok) shown++;
    });

    if(emptyFiltered){
      emptyFiltered.style.display = shown === 0 ? '' : 'none';
    }
  }

  function applySort(){
    if(!grid) return;
    const cards = getCards();

    // Only sort visible cards, but keep hidden ones attached too
    const visible = cards.filter(c => c.style.display !== 'none');
    const hidden = cards.filter(c => c.style.display === 'none');

    const mode = sort?.value || 'new';

    visible.sort((a,b) => {
      if(mode === 'az' || mode === 'za'){
        const ta = (a.getAttribute('data-title') || '');
        const tb = (b.getAttribute('data-title') || '');
        return mode === 'az' ? ta.localeCompare(tb) : tb.localeCompare(ta);
      }
      // newest
      const ca = parseInt(a.getAttribute('data-created') || '0', 10);
      const cb = parseInt(b.getAttribute('data-created') || '0', 10);
      return cb - ca;
    });

    // Re-append in order: visible sorted first, then hidden (to keep DOM complete)
    [...visible, ...hidden].forEach(el => grid.appendChild(el));
  }

  function refresh(){
    applyFilter();
    applySort();
  }

  // Modal
  function openModal(src, title, desc){
    modalImg.src = src;
    modalImg.alt = title || 'Foto';
    modalTitle.textContent = title || 'Foto';
    modalDesc.textContent = (desc && desc.trim()) ? desc : '-';

    modalOpen.href = src;
    modalDownload.href = src;

    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeModal(){
    modal.setAttribute('aria-hidden', 'true');
    modalImg.src = '';
    document.body.style.overflow = '';
  }

  // Events
  search && search.addEventListener('input', refresh);
  cat && cat.addEventListener('change', refresh);
  sort && sort.addEventListener('change', applySort);

  reset && reset.addEventListener('click', () => {
    if(search) search.value = '';
    if(cat) cat.value = '';
    if(sort) sort.value = 'new';
    refresh();
  });

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-preview]');
    if(btn){
      const src = btn.getAttribute('data-preview');
      const title = btn.getAttribute('data-ptitle') || 'Foto';
      const desc = btn.getAttribute('data-pdesc') || '-';
      openModal(src, title, desc);
      return;
    }
    if(e.target === modal) closeModal();
  });

  modalClose && modalClose.addEventListener('click', closeModal);

  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false'){
      closeModal();
    }
  });

  // Init
  refresh();
})();
</script>
@endsection
