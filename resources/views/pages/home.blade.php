@extends('layouts.app')
@section('title', 'Beranda')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
<style>
:root{
  --orange:#F58220;
  --orange2:#FF9A3D;
  --black:#0F1115;
  --black2:#151922;

  --text:#10131A;
  --muted:#667085;

  --bg:#FFFFFF;
  --soft:#F6F7FB;
  --line: rgba(16,19,26,.10);

  --r-xl:28px;
  --r-lg:22px;
  --r-md:16px;

  --shadow: 0 16px 50px rgba(0,0,0,.16);
  --shadow-soft: 0 10px 28px rgba(0,0,0,.10);

  --ease: cubic-bezier(.4,0,.2,1);
}

*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  overflow-x:hidden;
  font-family:'Inter',system-ui,-apple-system,Segoe UI,sans-serif;
  background:var(--bg);
  color:var(--text);
}

.container-xl{max-width:1240px;margin:0 auto;padding:0 28px}
@media(max-width:768px){.container-xl{padding:0 18px}}

.reveal{opacity:0;transform:translateY(18px);transition:opacity .8s var(--ease),transform .8s var(--ease)}
.reveal.in{opacity:1;transform:translateY(0)}

/* ================= HERO ================= */
.hero{position:relative;min-height:100vh;overflow:hidden;display:flex;align-items:center;background:var(--black)}
.hero-bg{
  position:absolute;inset:0;width:100%;height:100%;
  object-fit:cover;object-position:center;z-index:0;
  filter:brightness(1.03) contrast(1.08) saturate(1.05);
  transform:scale(1.02);
}
.hero-overlay{
  position:absolute;inset:0;z-index:1;pointer-events:none;
  background:linear-gradient(90deg,
    rgba(15,17,21,.08) 0%,
    rgba(15,17,21,.25) 35%,
    rgba(15,17,21,.70) 70%,
    rgba(15,17,21,.88) 100%
  );
}
.hero-overlay::after{
  content:"";position:absolute;inset:0;
  background:radial-gradient(circle at 70% 40%, rgba(245,130,32,.22) 0%, transparent 55%);
}
.hero-inner{position:relative;z-index:2;width:100%;padding:130px 0 90px}
.hero-grid{display:grid;grid-template-columns:1.2fr 1fr;gap:34px;align-items:center}

.hero-card{
  background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.14);
  backdrop-filter:blur(14px);
  border-radius:var(--r-xl);
  padding:44px 40px;
  box-shadow:var(--shadow);
}
.hero-badge{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 14px;border-radius:999px;
  background:rgba(245,130,32,.14);
  border:1px solid rgba(245,130,32,.25);
  color:rgba(255,255,255,.92);
  font-weight:900;letter-spacing:.6px;font-size:.92rem;text-transform:uppercase;
}
.hero-badge .dot{
  width:10px;height:10px;border-radius:50%;
  background:linear-gradient(135deg,var(--orange),var(--orange2));
  box-shadow:0 0 0 5px rgba(245,130,32,.12);
}
.hero-title{
  margin:18px 0 14px;
  font-family:'Poppins','Inter',sans-serif;
  font-size:clamp(2.1rem,3.4vw,3.35rem);
  font-weight:900;line-height:1.08;letter-spacing:-1px;
  color:#fff;
}
.hero-title span{color:var(--orange)}
.hero-desc{margin:0 0 18px;color:rgba(255,255,255,.86);font-size:1.05rem;line-height:1.85;max-width:56ch}

.hero-actions{display:flex;gap:12px;flex-wrap:wrap}
.btnx{
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  padding:14px 18px;border-radius:999px;font-weight:900;text-decoration:none;
  transition:transform .35s var(--ease), box-shadow .35s var(--ease), background .35s var(--ease), border-color .35s var(--ease);
  border:1px solid transparent;min-width:190px;user-select:none;
}
.btnx svg{width:18px;height:18px;transition:transform .25s ease}
.btnx:hover svg{transform:translateX(5px)}
.btnx:focus-visible{box-shadow:0 0 0 4px rgba(245,130,32,.25)}
.btnx-primary{
  background:linear-gradient(135deg,var(--orange),var(--orange2));
  color:#141824;
  box-shadow:0 14px 30px rgba(245,130,32,.25);
}
.btnx-primary:hover{transform:translateY(-3px);box-shadow:0 20px 45px rgba(245,130,32,.35)}
.btnx-ghost{
  background:rgba(255,255,255,.06);
  border-color:rgba(255,255,255,.22);
  color:#fff;
}
.btnx-ghost:hover{transform:translateY(-3px);background:rgba(255,255,255,.10);border-color:rgba(255,255,255,.32)}

/* Quick nav chips */
.quicknav{
  margin-top:18px;
  display:flex;flex-wrap:wrap;gap:10px;
}
.chip{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 12px;border-radius:999px;
  background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.16);
  color:rgba(255,255,255,.92);
  text-decoration:none;
  font-weight:900;
  transition:transform .25s var(--ease), border-color .25s var(--ease), background .25s var(--ease);
}
.chip i{color:var(--orange)}
.chip:hover{transform:translateY(-2px);border-color:rgba(245,130,32,.30);background:rgba(255,255,255,.10)}

/* scroll indicator */
.scroll{
  position:absolute;bottom:24px;left:50%;transform:translateX(-50%);
  z-index:2;cursor:pointer;user-select:none;opacity:.95;
}
.scroll .wrap{display:flex;flex-direction:column;align-items:center;gap:10px;animation:bounce 2.8s ease-in-out infinite}
@keyframes bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.scroll .txt{color:rgba(255,255,255,.75);letter-spacing:2px;font-weight:900;text-transform:uppercase;font-size:.82rem}
.scroll svg{width:28px;height:28px;color:var(--orange);filter:drop-shadow(0 6px 14px rgba(245,130,32,.25))}

/* ================= STATS ================= */
.stats{background:var(--black);padding:80px 0;position:relative;overflow:hidden}
.stats::after{content:"";position:absolute;inset:0;background:radial-gradient(circle at 20% 30%, rgba(245,130,32,.12) 0%, transparent 60%);pointer-events:none}
.stats-grid{position:relative;z-index:1;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
.stat{
  border-radius:var(--r-lg);
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);
  padding:26px 18px;text-align:center;
  transition:transform .35s var(--ease), border-color .35s var(--ease), background .35s var(--ease);
}
.stat:hover{transform:translateY(-6px);background:rgba(255,255,255,.08);border-color:rgba(245,130,32,.35)}
.stat .num{font-family:'Poppins','Inter',sans-serif;font-weight:900;font-size:2.4rem;color:var(--orange);line-height:1}
.stat .lbl{margin-top:10px;color:rgba(255,255,255,.85);font-weight:900;letter-spacing:1.4px;text-transform:uppercase;font-size:.92rem}

/* ================= SECTION ================= */
.section{padding:96px 0;background:var(--bg)}
.section.alt{background:var(--soft)}
.hdr{text-align:center;max-width:860px;margin:0 auto 44px}
.hdr .kicker{color:var(--orange);font-weight:900;letter-spacing:3px;text-transform:uppercase;font-size:.9rem;margin-bottom:10px}
.hdr h2{margin:0 0 12px;font-family:'Poppins','Inter',sans-serif;font-weight:900;letter-spacing:-.8px;font-size:clamp(1.8rem,2.8vw,2.6rem)}
.hdr p{margin:0;color:var(--muted);line-height:1.85;font-size:1.05rem}

/* ================= NEWS ================= */
.news-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
@media(max-width:1024px){.news-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.news-grid{grid-template-columns:1fr}}

.news-card{
  background:#fff;border:1px solid var(--line);border-radius:var(--r-lg);
  overflow:hidden;box-shadow:var(--shadow-soft);
  transition:transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease);
  display:flex;flex-direction:column;min-height:100%;
}
.news-card:hover{transform:translateY(-8px);border-color:rgba(245,130,32,.35);box-shadow:0 18px 45px rgba(0,0,0,.14)}
.news-thumb{position:relative;background:#eef1f6;overflow:hidden}
.news-thumb img{width:100%;height:220px;object-fit:cover;transition:transform .6s var(--ease);display:block}
.news-card:hover .news-thumb img{transform:scale(1.07)}
.news-tag{
  position:absolute;top:14px;left:14px;
  padding:8px 12px;border-radius:999px;
  font-weight:900;font-size:.78rem;letter-spacing:1px;text-transform:uppercase;
  color:#141824;background:linear-gradient(135deg,var(--orange),var(--orange2));
}
.news-body{padding:16px 16px 18px;display:flex;flex-direction:column;gap:10px;flex:1 1 auto}
.news-date{color:var(--muted);font-size:.9rem}
.news-title{
  font-family:'Poppins','Inter',sans-serif;font-weight:900;font-size:1.15rem;line-height:1.35;margin:0;color:var(--text);
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.news-excerpt{
  margin:0;color:var(--muted);line-height:1.75;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.news-actions{margin-top:auto;display:flex;gap:10px}
.nbtn{
  flex:1 1 auto;
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  padding:12px 14px;border-radius:999px;
  border:1px solid rgba(16,19,26,.12);
  background:linear-gradient(135deg, rgba(245,130,32,.12) 0%, rgba(245,130,32,.06) 100%);
  color:var(--black);font-weight:900;text-decoration:none;cursor:pointer;
  transition:transform .25s var(--ease), box-shadow .25s var(--ease), border-color .25s var(--ease);
}
.nbtn i{color:var(--orange)}
.nbtn:hover{transform:translateY(-2px);border-color:rgba(245,130,32,.30);box-shadow:0 16px 40px rgba(0,0,0,.10)}
.nbtn-icon{
  flex:0 0 auto;width:44px;padding:0;display:inline-grid;place-items:center;
  background:#fff;
}

/* ================= VISION ================= */
.vision-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
@media(max-width:1024px){.vision-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.vision-grid{grid-template-columns:1fr}}
.vcard{
  background:#fff;border:1px solid var(--line);border-radius:var(--r-xl);
  padding:28px 22px;box-shadow:var(--shadow-soft);
  transition:transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease);
}
.vcard:hover{transform:translateY(-8px);border-color:rgba(245,130,32,.35);box-shadow:0 18px 45px rgba(0,0,0,.14)}
.vicon{
  width:64px;height:64px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  background:rgba(245,130,32,.10);
  border:1px solid rgba(245,130,32,.18);
  margin-bottom:14px;
}
.vicon svg{width:28px;height:28px;color:var(--orange)}
.vtitle{font-family:'Poppins','Inter',sans-serif;font-weight:900;margin:0 0 10px;font-size:1.2rem}
.vtext{margin:0;color:var(--muted);line-height:1.85}

/* ================= COMMENTS (contacts) ================= */
.comments{
  background: radial-gradient(900px 520px at 12% 10%, rgba(245,130,32,.10) 0%, transparent 55%),
              radial-gradient(900px 520px at 90% 0%, rgba(255,154,61,.08) 0%, transparent 55%),
              var(--soft);
}
.cgrid{
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  align-items:start;
}
@media(max-width:980px){.cgrid{grid-template-columns:1fr}}

.panel{
  background:#fff;
  border:1px solid var(--line);
  border-radius:var(--r-xl);
  box-shadow:var(--shadow-soft);
  padding:18px;
}
.panel h3{
  margin:0 0 6px;
  font-family:'Poppins','Inter',sans-serif;
  font-weight:900;
  letter-spacing:-.3px;
}
.panel p{margin:0 0 14px;color:var(--muted);line-height:1.8}

.formgrid{
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
@media(max-width:640px){.formgrid{grid-template-columns:1fr}}

.field{
  display:flex;flex-direction:column;gap:8px;
}
.field label{
  font-weight:900;
  color:var(--black);
  font-size:.92rem;
}
.input, .textarea, .select{
  width:100%;
  border:1px solid rgba(16,19,26,.14);
  border-radius:16px;
  padding:12px 12px;
  outline:none;
  background:#fff;
  transition:border-color .25s var(--ease), box-shadow .25s var(--ease);
  font-weight:650;
}
.textarea{min-height:120px;resize:none;line-height:1.7}
.input:focus, .textarea:focus{
  border-color:rgba(245,130,32,.55);
  box-shadow:0 0 0 4px rgba(245,130,32,.16);
}
.helper{
  display:flex;justify-content:space-between;gap:10px;
  color:rgba(16,19,26,.55);
  font-weight:800;font-size:.85rem;
}
.btn-send{
  width:100%;
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  padding:12px 14px;border-radius:999px;
  border:1px solid transparent;
  background:linear-gradient(135deg,var(--orange),var(--orange2));
  color:#151922;font-weight:900;
  box-shadow:0 14px 30px rgba(245,130,32,.18);
  cursor:pointer;
  transition:transform .25s var(--ease), box-shadow .25s var(--ease);
}
.btn-send:hover{transform:translateY(-2px);box-shadow:0 18px 40px rgba(245,130,32,.26)}

.list{
  display:flex;flex-direction:column;gap:12px;
}
.item{
  border:1px solid rgba(16,19,26,.10);
  border-radius:18px;
  padding:14px;
  background: linear-gradient(135deg, rgba(245,130,32,.06), rgba(255,154,61,.03));
}
.item-top{display:flex;justify-content:space-between;gap:10px;align-items:flex-start}
.item-name{font-weight:900;color:var(--black)}
.item-date{color:rgba(16,19,26,.55);font-weight:800;font-size:.85rem;white-space:nowrap}
.item-subj{margin-top:6px;font-weight:900;color:var(--black)}
.item-msg{
  margin-top:6px;color:var(--muted);line-height:1.75;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.item-actions{margin-top:10px;display:flex;gap:10px}
.ibtn{
  display:inline-flex;align-items:center;gap:10px;justify-content:center;
  padding:10px 12px;border-radius:999px;
  border:1px solid rgba(16,19,26,.12);
  background:#fff;
  font-weight:900;color:var(--black);
  cursor:pointer;text-decoration:none;
  transition:transform .25s var(--ease), border-color .25s var(--ease), box-shadow .25s var(--ease);
}
.ibtn i{color:var(--orange)}
.ibtn:hover{transform:translateY(-2px);border-color:rgba(245,130,32,.28);box-shadow:0 16px 36px rgba(0,0,0,.10)}

.alert{
  border-radius:18px;
  padding:12px 14px;
  border:1px solid rgba(16,19,26,.12);
  background:rgba(245,130,32,.08);
  font-weight:900;
}

/* ================= Modal ================= */
.modal{
  position:fixed; inset:0;
  display:none; align-items:center; justify-content:center;
  padding:16px; background: rgba(15,17,21,.72);
  z-index:9999;
}
.modal[aria-hidden="false"]{display:flex}
.modal-dialog{
  width:min(900px,100%);
  background:#fff;
  border-radius:var(--r-xl);
  overflow:hidden;
  border:1px solid rgba(255,255,255,.18);
  box-shadow:var(--shadow);
}
.modal-top{
  display:flex;justify-content:space-between;align-items:center;gap:12px;
  padding:12px 14px;border-bottom:1px solid rgba(16,19,26,.10);
  background: rgba(255,255,255,.92);
  backdrop-filter: blur(10px);
}
.modal-title{margin:0;font-weight:900;color:var(--black);font-size:1.05rem;line-height:1.25}
.modal-close{
  width:42px;height:42px;border-radius:999px;
  border:1px solid rgba(16,19,26,.12);
  background:#fff;cursor:pointer;
  display:grid;place-items:center;
  box-shadow:var(--shadow-soft);
}
.modal-close i{color:var(--black)}
.modal-body{padding:14px 16px 16px}
.mmeta{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px}
.mchip{
  display:inline-flex;align-items:center;gap:8px;
  padding:8px 12px;border-radius:999px;
  background:rgba(245,130,32,.10);
  border:1px solid rgba(245,130,32,.20);
  font-weight:900;color:var(--black);
}
.mchip i{color:var(--orange)}
.mtext{color:var(--muted);line-height:1.85;white-space:pre-wrap}

/* ================= Mobile hero clean ================= */
@media (max-width:768px){
  .hero{min-height:auto;display:block}
  .hero-bg{
    position:relative;height:58vh;min-height:420px;transform:none;
    object-position:center top;
    filter:brightness(1.06) contrast(1.08) saturate(1.06);
  }
  .hero-overlay{display:none}
  .hero-inner{padding:0}
  .hero-grid{grid-template-columns:1fr;gap:0}
  .hero-grid > div:first-child{display:none}
  .hero-card{
    margin-top:-24px;
    padding:26px 18px;
    background: rgba(15,17,21,.96);
    border-color: rgba(255,255,255,.10);
    backdrop-filter: blur(10px);
  }
  .btnx{width:100%;min-width:0}
  .scroll{position:static;transform:none;margin-top:14px}
}
@media (max-width:520px){
  .hero-bg{height:56vh;min-height:380px}
  .stats-grid{grid-template-columns:1fr}
}
@media (max-width:980px){
  .hero-grid{grid-template-columns:1fr}
  .hero-card{max-width:720px;margin-left:auto;margin-right:auto}
  .hero-inner{padding:120px 0 90px}
  .stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}

/* Reduce motion */
@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;scroll-behavior:auto !important;}
}
</style>

{{-- HERO --}}
<section class="hero">
  <img
    src="{{ asset('foto/pakAbdullah.jpeg') }}"
    class="hero-bg"
    alt="H. Abdullah M.Pd"
    loading="eager"
    onerror="this.onerror=null;this.src='{{ asset('foto/placeholder-hero.jpg') }}';"
  />
  <div class="hero-overlay"></div>

  <div class="hero-inner">
    <div class="container-xl">
      <div class="hero-grid">
        <div></div>

        <div class="hero-card reveal">
          <div class="hero-badge">
            <span class="dot"></span>
            MAJU • SEJAHTERA • BERKEADILAN
          </div>

          <h1 class="hero-title">H. Abdullah <span>M.Pd.</span></h1>

          <p class="hero-desc">
            Bersama membangun Riau yang maju, berdaya saing, dan berkeadilan.
          </p>

          <div class="hero-actions">
            <a href="#vision" class="btnx btnx-primary">
              <span>Pelajari Program</span>
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
              </svg>
            </a>

            <a href="#news" class="btnx btnx-ghost">
              <span>Lihat Berita</span>
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
              </svg>
            </a>
          </div>

          <div class="quicknav">
            <a class="chip" href="#news"><i class="fa-solid fa-bolt"></i> Update</a>
            <a class="chip" href="#vision"><i class="fa-solid fa-layer-group"></i> Program</a>
            <a class="chip" href="#aspirasi"><i class="fa-solid fa-message"></i> Aspirasi</a>
          <a class="chip" href="{{ route('galeri') }}"><i class="fa-solid fa-image"></i> Galeri</a>

          </div>
        </div>
      </div>
    </div>

    <div class="scroll" role="button" tabindex="0" aria-label="Scroll ke statistik">
      <div class="wrap">
        <span class="txt">SCROLL</span>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
      </div>
    </div>
  </div>
</section>

{{-- ================= STATS ================= --}}
<section class="stats" id="stats" aria-label="Statistik">
  <div class="container-xl">
    <div class="stats-grid">
      @php
        $stats = [
          ['target' => 1000, 'label' => 'UMKM Diberdayakan'],
          ['target' => 50,   'label' => 'Sekolah Berkualitas'],
          ['target' => 100,  'label' => 'Fasilitas Kesehatan'],
          ['target' => 85,   'label' => 'Kepuasan Masyarakat', 'suffix' => '%'],
        ];
      @endphp

      @foreach($stats as $s)
        <div class="stat reveal">
          <div class="num stat-number"
               data-target="{{ $s['target'] }}"
               data-suffix="{{ $s['suffix'] ?? '+' }}">0</div>
          <div class="lbl">{{ $s['label'] }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= NEWS ================= --}}
<section class="section alt" id="news" aria-label="Berita">
  <div class="container-xl">

    <header class="hdr reveal">
      <div class="kicker">Berita & Update</div>
      <h2>Kabar Terbaru dari Riau</h2>
      <p>Ikuti perkembangan program dan kegiatan bersama H. Abdullah M.Pd.</p>

      {{-- Toolbar news --}}
      <div style="margin-top:18px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <div class="chip" style="background:#fff;border-color:rgba(16,19,26,.12);color:var(--black);cursor:default;">
          <i class="fa-solid fa-newspaper"></i>
          <span>Total: {{ is_countable($berita) ? count($berita) : $berita->count() ?? 0 }}</span>
        </div>

        <div style="position:relative;min-width:260px;flex:1 1 360px;max-width:520px;">
          <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(16,19,26,.55)"></i>
          <input id="newsSearch"
                 type="text"
                 placeholder="Cari berita… (Ctrl + K)"
                 autocomplete="off"
                 class="input"
                 style="padding-left:42px;border-radius:999px;">
        </div>

        <a href="{{ route('berita') }}"
           class="chip"
           style="background:#fff;border-color:rgba(16,19,26,.12);color:var(--black);">
          <i class="fa-solid fa-arrow-right-long"></i> Lihat Semua
        </a>
      </div>
    </header>

    <div class="news-grid" id="newsGrid">
      @forelse($berita as $item)
        @php
          $img = $item->foto ? asset('storage/'.$item->foto) : asset('foto/news-default.jpg');
          $title = $item->judul ?? 'Berita';
          $cat = $item->kategori ?? 'Informasi';
          $date = $item->created_at?->format('d F Y') ?? '';
          $excerptShort = \Str::limit(strip_tags($item->ringkas ?? ''), 140);
          $excerptFull  = strip_tags($item->ringkas ?? '');
          $detailUrl = route('berita.detail', $item->id);
        @endphp

        <article class="news-card reveal news-item"
          data-title="{{ strtolower($title) }}"
          data-text="{{ strtolower($excerptFull) }}"
          data-btitle="{{ e($title) }}"
          data-bcat="{{ e($cat) }}"
          data-bdate="{{ e($date) }}"
          data-bimg="{{ e($img) }}"
          data-bexcerpt="{{ e($excerptFull) }}"
          data-burl="{{ e($detailUrl) }}"
        >
          <div class="news-thumb">
            <div class="news-tag">{{ $cat }}</div>
            <img
              src="{{ $img }}"
              alt="{{ e($title) }}"
              loading="lazy"
              onerror="this.onerror=null;this.src='{{ asset('foto/news-default.jpg') }}';"
            />
          </div>

          <div class="news-body">
            <div class="news-date"><span>{{ $date }}</span></div>
            <h3 class="news-title">{{ e($title) }}</h3>
            <p class="news-excerpt">{{ $excerptShort }}</p>

            <div class="news-actions">
              <button type="button" class="nbtn js-preview">
                <i class="fa-regular fa-eye"></i> Preview
              </button>
              <a href="{{ $detailUrl }}" class="nbtn nbtn-icon" aria-label="Baca detail">
                <i class="fa-solid fa-arrow-right-long"></i>
              </a>
            </div>
          </div>
        </article>
      @empty
        <div class="reveal" style="grid-column:1/-1;text-align:center;color:var(--muted);padding:20px 0;">
          Belum ada berita terbaru.
        </div>
      @endforelse
    </div>

  </div>
</section>

{{-- ================= VISION ================= --}}
<section class="section" id="vision" aria-label="Program Unggulan">
  <div class="container-xl">
    <header class="hdr reveal">
      <div class="kicker">Program Unggulan</div>
      <h2>Pilar Pembangunan Riau</h2>
      <p>Tiga pilar utama untuk menciptakan Riau yang lebih baik, sejahtera, dan berkeadilan.</p>
    </header>

    <div class="vision-grid">
      @php
        $visions = [
          [
            'title' => 'Ekonomi Berkelanjutan',
            'text'  => 'Pemberdayaan UMKM, lapangan kerja, dan investasi tepat sasaran untuk pertumbuhan inklusif.',
            'icon'  => 'trend'
          ],
          [
            'title' => 'Pendidikan Berkualitas',
            'text'  => 'Akses merata, kualitas meningkat, infrastruktur pendidikan kuat, dan guru berkompeten.',
            'icon'  => 'book'
          ],
          [
            'title' => 'Kesehatan Optimal',
            'text'  => 'Layanan merata, fasilitas meningkat, dan program preventif untuk masyarakat lebih sehat.',
            'icon'  => 'heart'
          ],
        ];
      @endphp

      @foreach($visions as $v)
        <article class="vcard reveal">
          <div class="vicon" aria-hidden="true">
            @if($v['icon'] === 'trend')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
              </svg>
            @elseif($v['icon'] === 'book')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
              </svg>
            @else
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
              </svg>
            @endif
          </div>

          <h3 class="vtitle">{{ $v['title'] }}</h3>
          <p class="vtext">{{ $v['text'] }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= ASPIRASI (CONTACTS) ================= --}}
<section class="section comments" id="aspirasi" aria-label="Aspirasi">
  <div class="container-xl">
    <header class="hdr reveal">
      <div class="kicker">Aspirasi</div>
      <h2>Kirim Pesan & Aspirasi</h2>
      <p>Sampaikan masukan. Pesan Anda akan kami terima dengan baik dan profesional.</p>
    </header>

    <div class="cgrid">
      {{-- Form --}}
      <div class="panel reveal">
        <h3>Kirim Aspirasi</h3>
        <p>Isi data singkat, lalu tulis pesan Anda. (Maks 2000 karakter)</p>

        @if(session('success'))
          <div class="alert" style="margin-bottom:12px;">
            <i class="fa-solid fa-circle-check" style="color:var(--orange);margin-right:8px;"></i>
            {{ session('success') }}
          </div>
        @endif

        <form method="POST" action="{{ route('kontak.kirim') }}" id="aspirasiForm" novalidate>
          @csrf

          <div class="formgrid">
            <div class="field">
              <label for="nama">Nama *</label>
              <input class="input" id="nama" name="nama" required maxlength="120"
                     value="{{ old('nama') }}" placeholder="Nama lengkap">
              @error('nama') <div style="color:#b42318;font-weight:800;">{{ $message }}</div> @enderror
            </div>

            <div class="field">
              <label for="email">Email *</label>
              <input class="input" id="email" type="email" name="email" required maxlength="160"
                     value="{{ old('email') }}" placeholder="nama@email.com">
              @error('email') <div style="color:#b42318;font-weight:800;">{{ $message }}</div> @enderror
            </div>

            <div class="field">
              <label for="hp">No. HP</label>
              <input class="input" id="hp" name="hp" maxlength="30"
                     value="{{ old('hp') }}" placeholder="08xxxxxxxxxx">
              @error('hp') <div style="color:#b42318;font-weight:800;">{{ $message }}</div> @enderror
            </div>

            <div class="field">
              <label for="subjek">Subjek</label>
              <input class="input" id="subjek" name="subjek" maxlength="160"
                     value="{{ old('subjek') }}" placeholder="Contoh: Infrastruktur / Pendidikan">
              @error('subjek') <div style="color:#b42318;font-weight:800;">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="field" style="margin-top:12px;">
            <label for="pesan">Pesan *</label>
            <textarea class="textarea" id="pesan" name="pesan" required maxlength="2000"
                      placeholder="Tulis aspirasi Anda...">{{ old('pesan') }}</textarea>
            <div class="helper">
              <span id="msgHint">Tulis dengan jelas dan sopan.</span>
              <span><span id="charCount">0</span>/2000</span>
            </div>
            @error('pesan') <div style="color:#b42318;font-weight:800;">{{ $message }}</div> @enderror
          </div>

          <div style="margin-top:14px;">
            <button class="btn-send" type="submit">
              <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
            </button>
          </div>
        </form>
      </div>

      {{-- List komentar/pesan --}}
      <div class="panel reveal">
        <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-end;flex-wrap:wrap;">
          <div>
            <h3 style="margin:0 0 6px;">Pesan Masuk</h3>
            <p style="margin:0;color:var(--muted);">Beberapa aspirasi terbaru yang masuk.</p>
          </div>

          <div style="position:relative;min-width:240px;flex:1 1 280px;max-width:360px;">
            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(16,19,26,.55)"></i>
            <input id="commentSearch" type="text" placeholder="Cari pesan…" class="input" style="padding-left:42px;border-radius:999px;">
          </div>
        </div>

        <div style="height:12px;"></div>

        @if(empty($comments) || $comments->count() === 0)
          <div class="alert">Belum ada pesan yang ditampilkan.</div>
        @else
          <div class="list" id="commentList">
            @foreach($comments as $c)
              @php
                $nama = $c->nama ?? 'Anonim';
                $subjek = $c->subjek ?: 'Aspirasi';
                $date = $c->created_at?->format('d M Y') ?? '';
                $msg = $c->pesan ?? '';
                $msgShort = \Str::limit($msg, 220);
              @endphp

              <div class="item comment-item"
                data-search="{{ strtolower($nama.' '.$subjek.' '.$msg) }}"
                data-cname="{{ e($nama) }}"
                data-csub="{{ e($subjek) }}"
                data-cdate="{{ e($date) }}"
                data-cmsg="{{ e($msg) }}"
              >
                <div class="item-top">
                  <div class="item-name">{{ e($nama) }}</div>
                  <div class="item-date">{{ $date }}</div>
                </div>
                <div class="item-subj">{{ e($subjek) }}</div>
                <div class="item-msg">{{ e($msgShort) }}</div>
                <div class="item-actions">
                  <button type="button" class="ibtn js-cpreview">
                    <i class="fa-regular fa-eye"></i> Lihat
                  </button>
                </div>
              </div>
            @endforeach
          </div>

          <div style="margin-top:14px;">
            {{ $comments->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

@include('partials.visi')

{{-- ================= MODAL PREVIEW (Reusable) ================= --}}
<div class="modal" id="previewModal" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal-dialog" role="document">
    <div class="modal-top">
      <h3 class="modal-title" id="modalTitle">Preview</h3>
      <button class="modal-close" type="button" id="modalClose" aria-label="Tutup">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="modal-body">
      <div class="mmeta" id="modalMeta"></div>
      <div class="mtext" id="modalText"></div>

      <div style="margin-top:12px; display:none;" id="modalActionWrap">
        <a class="ibtn" id="modalAction" href="#">
          <i class="fa-solid fa-arrow-right-long"></i> Baca Detail
        </a>
      </div>
    </div>
  </div>
</div>




    <script>
document.addEventListener('DOMContentLoaded', () => {
  // ===== Counter (pakai data-suffix) =====
  const stats = document.querySelector('#stats');
  const nums = document.querySelectorAll('.stat-number');
  let done = false;

  const co = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if (en.isIntersecting && !done) {
        done = true;
        nums.forEach(el => {
          const target = Number(el.dataset.target || 0);
          const suffix = el.dataset.suffix || '+';
          const duration = 1400;
          const start = performance.now();

          const tick = (now) => {
            const p = Math.min((now - start) / duration, 1);
            el.textContent = Math.floor(target * p);
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = target + suffix;
          };
          requestAnimationFrame(tick);
        });
      }
    });
  }, { threshold: 0.45 });

  if (stats) co.observe(stats);

  // ===== Search NEWS (Ctrl+K) =====
  const newsInput = document.getElementById('newsSearch');
  const newsItems = Array.from(document.querySelectorAll('.news-item'));

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      newsInput?.focus();
    }
  });

  function filterNews(){
    const q = (newsInput?.value || '').trim().toLowerCase();
    newsItems.forEach(card => {
      const t = card.dataset.title || '';
      const x = card.dataset.text || '';
      const ok = !q || t.includes(q) || x.includes(q);
      card.style.display = ok ? '' : 'none';
    });
  }
  newsInput?.addEventListener('input', filterNews);

  // ===== Search COMMENTS =====
  const cInput = document.getElementById('commentSearch');
  const cItems = Array.from(document.querySelectorAll('.comment-item'));
  function filterComments(){
    const q = (cInput?.value || '').trim().toLowerCase();
    cItems.forEach(it => {
      const blob = it.dataset.search || '';
      it.style.display = (!q || blob.includes(q)) ? '' : 'none';
    });
  }
  cInput?.addEventListener('input', filterComments);
});


document.addEventListener('DOMContentLoaded', () => {
  // Smooth scroll -> stats
  const scrollBtn = document.querySelector('.scroll');
  const stats = document.querySelector('#stats');
  if (scrollBtn && stats) {
    const go = () => stats.scrollIntoView({behavior:'smooth', block:'start'});
    scrollBtn.addEventListener('click', go);
    scrollBtn.addEventListener('keydown', (e)=> {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); }
    });
  }

  // Reveal
  const io = new IntersectionObserver((entries, obs) => {
    entries.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('in'); obs.unobserve(en.target); }
    });
  }, { threshold: 0.12, rootMargin: '60px' });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // Counter
  const nums = document.querySelectorAll('.stat-number');
  let done = false;
  const co = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if (en.isIntersecting && !done) {
        done = true;
        nums.forEach(el => {
          const target = Number(el.dataset.target || 0);
          const duration = 1400;
          const start = performance.now();
          const label = el.closest('.stat')?.querySelector('.lbl')?.textContent?.toLowerCase() || '';
          const suffix = label.includes('kepuasan') ? '%' : '+';
          const tick = (now) => {
            const p = Math.min((now - start) / duration, 1);
            el.textContent = Math.floor(target * p);
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = target + suffix;
          };
          requestAnimationFrame(tick);
        });
      }
    });
  }, { threshold: 0.45 });
  if (stats) co.observe(stats);

  // ===== Modal preview (shared) =====
  const modal = document.getElementById('previewModal');
  const modalTitle = document.getElementById('modalTitle');
  const modalMeta = document.getElementById('modalMeta');
  const modalText = document.getElementById('modalText');
  const modalClose = document.getElementById('modalClose');
  const actionWrap = document.getElementById('modalActionWrap');
  const actionBtn = document.getElementById('modalAction');

  function openModal({title, metaChips = [], text = '', actionUrl = ''}) {
    modalTitle.textContent = title || 'Preview';
    modalMeta.innerHTML = metaChips.map(ch => `<span class="mchip"><i class="${ch.icon}"></i> ${ch.text}</span>`).join('');
    modalText.textContent = text || '';
    if (actionUrl) {
      actionWrap.style.display = '';
      actionBtn.href = actionUrl;
    } else {
      actionWrap.style.display = 'none';
      actionBtn.href = '#';
    }
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeModal(){
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }
  modalClose?.addEventListener('click', closeModal);
  document.addEventListener('keydown', (e)=> {
    if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') closeModal();
  });
  modal.addEventListener('click', (e)=> { if (e.target === modal) closeModal(); });

  // News preview
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.js-preview');
    if (!btn) return;
    const card = btn.closest('.news-card');
    if (!card) return;

    const t = card.dataset.btitle || 'Berita';
    const c = card.dataset.bcat || 'Informasi';
    const d = card.dataset.bdate || '';
    const x = card.dataset.bexcerpt || '';
    const url = card.dataset.burl || '';

    openModal({
      title: t,
      metaChips: [
        {icon:'fa-solid fa-layer-group', text:c},
        {icon:'fa-solid fa-calendar-days', text:d || '-'}
      ],
      text: x,
      actionUrl: url
    });
  });

  // Comment preview
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.js-cpreview');
    if (!btn) return;
    const item = btn.closest('.item');
    if (!item) return;

    const name = item.dataset.cname || 'Anonim';
    const sub = item.dataset.csub || 'Aspirasi';
    const date = item.dataset.cdate || '-';
    const msg = item.dataset.cmsg || '';

    openModal({
      title: sub,
      metaChips: [
        {icon:'fa-solid fa-user', text:name},
        {icon:'fa-solid fa-calendar-days', text:date}
      ],
      text: msg,
      actionUrl: '' // komentar tidak perlu detail page
    });
  });

  // ===== Form UX =====
  const textarea = document.getElementById('pesan');
  const charCount = document.getElementById('charCount');
  function updateCount(){
    if(!textarea || !charCount) return;
    charCount.textContent = (textarea.value || '').length;
    // autosize
    textarea.style.height = 'auto';
    textarea.style.height = Math.min(textarea.scrollHeight, 260) + 'px';
  }
  textarea?.addEventListener('input', updateCount);
  updateCount();

  // Basic validation (UX only)
  const form = document.getElementById('aspirasiForm');
  form?.addEventListener('submit', (e) => {
    const nama = document.getElementById('nama');
    const email = document.getElementById('email');
    if(!nama.value.trim() || !email.value.trim() || !textarea.value.trim()){
      e.preventDefault();
      openModal({
        title: 'Lengkapi Form',
        metaChips: [{icon:'fa-solid fa-circle-exclamation', text:'Wajib diisi'}],
        text: 'Mohon isi Nama, Email, dan Pesan sebelum mengirim.',
        actionUrl: ''
      });
    }
  });
});
</script>
@endsection
