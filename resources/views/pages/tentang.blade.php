@extends('layouts.app')
@section('title', 'Tentang Saya - H. Abdullah')

@section('content')
<style>
/* ==========================================================
   ABOUT — CONSISTENT THEME (Home Style)
   - No CDN, no Google Fonts
   - Inline SVG only
========================================================== */
:root{
  --pks-orange:#F58220;
  --pks-orange-2:#FF9A3D;
  --pks-black:#0F1115;
  --pks-white:#FFFFFF;

  --text:#10131A;
  --muted:#667085;

  --bg:#FFFFFF;
  --soft:#F6F7FB;
  --line: rgba(16,19,26,.10);

  --radius-xl:28px;
  --radius-lg:22px;
  --radius-md:16px;

  --shadow: 0 16px 50px rgba(0,0,0,.16);
  --shadow-soft: 0 10px 28px rgba(0,0,0,.10);

  --ease: cubic-bezier(.4,0,.2,1);
}

*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  overflow-x:hidden;
  font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji";
  background: var(--bg);
  color: var(--text);
  line-height: 1.7;
}

.container-xl{max-width:1240px;margin:0 auto;padding:0 28px}
@media(max-width:768px){.container-xl{padding:0 18px}}

/* reveal (match home) */
.reveal{opacity:0;transform:translateY(18px);transition:opacity .8s var(--ease),transform .8s var(--ease)}
.reveal.animate-in{opacity:1;transform:translateY(0)}

/* section heading (match home) */
.hdr{text-align:center;max-width:860px;margin:0 auto 44px}
.hdr .kicker{
  color: var(--pks-orange);
  font-weight: 900;
  letter-spacing: 3px;
  text-transform: uppercase;
  font-size: .9rem;
  margin-bottom: 10px;
}
.hdr h2{
  margin:0 0 12px;
  font-weight: 950;
  letter-spacing:-.8px;
  font-size: clamp(1.8rem, 2.8vw, 2.6rem);
}
.hdr p{margin:0;color:var(--muted);line-height:1.85;font-size:1.05rem}

/* ==========================================================
   HERO (consistent with home black section)
========================================================== */
.about-hero{
  position:relative;
  overflow:hidden;
  background: var(--pks-black);
  padding: 120px 0 80px;
}
.about-hero::after{
  content:"";
  position:absolute; inset:0;
  background:
    radial-gradient(circle at 18% 25%, rgba(245,130,32,.18) 0%, transparent 55%),
    radial-gradient(circle at 82% 15%, rgba(255,154,61,.12) 0%, transparent 60%),
    linear-gradient(90deg, rgba(15,17,21,.20) 0%, rgba(15,17,21,.62) 60%, rgba(15,17,21,.30) 100%);
  pointer-events:none;
}
.hero-grid{
  position:relative; z-index:1;
  display:grid;
  grid-template-columns: 1.25fr .95fr;
  gap: 22px;
  align-items:end;
}
@media(max-width:980px){.hero-grid{grid-template-columns:1fr}}

.hero-badge{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 14px;border-radius:999px;
  background: rgba(245,130,32,.14);
  border: 1px solid rgba(245,130,32,.25);
  color: rgba(255,255,255,.92);
  font-weight: 900; letter-spacing:.6px;
  font-size:.92rem; text-transform:uppercase;
}
.hero-badge .dot{
  width:10px;height:10px;border-radius:50%;
  background: linear-gradient(135deg, var(--pks-orange), var(--pks-orange-2));
  box-shadow: 0 0 0 5px rgba(245,130,32,.12);
}
.hero-title{
  margin: 16px 0 12px;
  font-weight: 950;
  letter-spacing:-1px;
  font-size: clamp(2.05rem, 3.4vw, 3.35rem);
  line-height: 1.06;
  color: #fff;
}
.hero-title span{color: var(--pks-orange)}
.hero-sub{
  margin:0;
  color: rgba(255,255,255,.84);
  font-size: 1.06rem;
  line-height: 1.95;
  max-width: 76ch;
}

/* right glass card */
.hero-mini{
  background: rgba(255,255,255,.08);
  border: 1px solid rgba(255,255,255,.14);
  border-radius: var(--radius-xl);
  padding: 18px;
  backdrop-filter: blur(12px);
  box-shadow: 0 18px 45px rgba(0,0,0,.22);
}
.mini-row{
  display:flex;gap:12px;padding:12px 10px;align-items:flex-start;
}
.mini-row + .mini-row{
  border-top: 1px solid rgba(255,255,255,.10);
  margin-top: 8px; padding-top: 14px;
}
.mini-ic{
  width:46px;height:46px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  background: rgba(245,130,32,.14);
  border: 1px solid rgba(245,130,32,.24);
  flex:0 0 auto;
}
.mini-ic svg{width:22px;height:22px;fill:none;stroke:var(--pks-orange);stroke-width:2}
.mini-t{margin:0 0 4px;font-weight:950;color:rgba(255,255,255,.95)}
.mini-v{margin:0;color:rgba(255,255,255,.78);line-height:1.7}

/* ==========================================================
   CONTENT
========================================================== */
.section{padding:96px 0;background:var(--bg)}
.section.alt{background:var(--soft)}

.profile{
  display:grid;
  grid-template-columns: 380px 1fr;
  gap: 22px;
  align-items:start;
}
@media(max-width:992px){.profile{grid-template-columns:1fr}}

.card{
  background:#fff;
  border:1px solid var(--line);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-soft);
  overflow:hidden;
}

/* left card */
.media{position:relative;padding:18px}
.avatar{
  width:100%;
  height: 460px;
  object-fit: cover;
  border-radius: 18px;
  display:block;
  filter: contrast(1.06) saturate(1.03);
  background:#eef1f6;
}
@media(max-width:560px){.avatar{height:380px}}

.badge{
  position:absolute;top:28px;left:28px;
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 12px;border-radius:999px;
  background: rgba(15,17,21,.70);
  border: 1px solid rgba(255,255,255,.16);
  color:#fff;font-weight:900;font-size:.84rem;
  backdrop-filter: blur(10px);
}
.badge svg{width:18px;height:18px;fill:none;stroke:var(--pks-orange);stroke-width:2}

.quick{
  padding: 18px 18px 22px;
  border-top:1px solid rgba(16,19,26,.08);
  display:flex;flex-direction:column;gap:10px;
}
.qrow{
  display:flex;gap:12px;align-items:flex-start;
  padding:12px;border-radius:18px;
  background: rgba(245,130,32,.06);
  border: 1px solid rgba(245,130,32,.14);
}
.qic{
  width:44px;height:44px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.18);
  flex:0 0 auto;
}
.qic svg{width:20px;height:20px;fill:none;stroke:var(--pks-orange);stroke-width:2}
.qt{font-weight:950;margin:0 0 2px}
.qv{margin:0;color:var(--muted);line-height:1.65}

/* right card */
.right-card{padding:28px}
@media(max-width:560px){.right-card{padding:22px}}

.name{
  font-weight:950;letter-spacing:-.9px;
  font-size: clamp(1.75rem, 2.3vw, 2.25rem);
  margin:0 0 6px;color:#0b1220;
}
.role{
  display:inline-flex;align-items:center;gap:10px;
  font-weight:950;color:var(--pks-orange);
  margin-bottom:14px;
}
.role svg{width:18px;height:18px;fill:none;stroke:var(--pks-orange);stroke-width:2}

.hr{height:1px;background: rgba(16,19,26,.10);margin:16px 0 18px}

.bio{margin:0;color:var(--muted);line-height:1.95;font-size:1.02rem}
.bio strong{color:#111827}

/* info grid */
.bio-grid{
  display:grid;
  grid-template-columns: repeat(2, minmax(0,1fr));
  gap:14px;
  margin-top:18px;
}
@media(max-width:992px){.bio-grid{grid-template-columns:1fr}}

.bio-item{
  border:1px solid rgba(16,19,26,.10);
  border-radius:18px;
  padding:14px;
  display:flex;gap:12px;align-items:flex-start;
  background:#fff;
  box-shadow: var(--shadow-soft);
  transition: transform .22s var(--ease), border-color .22s var(--ease), box-shadow .22s var(--ease);
}
.bio-item:hover{
  transform: translateY(-3px);
  border-color: rgba(245,130,32,.28);
  box-shadow: 0 18px 45px rgba(0,0,0,.10);
}
.bio-ic{
  width:46px;height:46px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.18);
  flex:0 0 auto;
}
.bio-ic svg{width:20px;height:20px;fill:none;stroke:var(--pks-orange);stroke-width:2}
.bio-t label{display:block;font-size:.82rem;font-weight:900;color:#7a8395;margin-bottom:4px}
.bio-t p{margin:0;font-weight:950;color:#0b1220}

/* section title (match home feel) */
.section-title{
  margin: 22px 0 10px;
  font-weight: 950;
  letter-spacing: -.5px;
  font-size: 1.28rem;
  color: #0b1220;
}
.section-title::after{
  content:"";
  display:block;
  width:58px;height:4px;margin-top:10px;border-radius:999px;
  background: linear-gradient(135deg, var(--pks-orange), var(--pks-orange-2));
  opacity:.95;
}
.section-sub{margin:14px 0 0;color:var(--muted);line-height:1.95}

/* visi misi cards */
.vm{
  display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px;
}
@media(max-width:992px){.vm{grid-template-columns:1fr}}
.vm-card{
  background:#fff;
  border:1px solid rgba(16,19,26,.10);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-soft);
  padding:20px;
}
.vm-head{display:flex;align-items:center;gap:12px;margin-bottom:10px}
.vm-ic{
  width:46px;height:46px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.18);
}
.vm-ic svg{width:20px;height:20px;fill:none;stroke:var(--pks-orange);stroke-width:2}
.vm-card h3{margin:0;font-weight:950;letter-spacing:-.2px;font-size:1.16rem;color:#0b1220}
.small{font-size:.92rem;color:var(--muted)}
.vm-card p{margin:0;color:var(--muted);line-height:1.95}
.vm-card ul{list-style:none;padding:0;margin:0}
.vm-card li{
  position:relative;padding-left:22px;margin:10px 0;color:var(--muted);line-height:1.95;
}
.vm-card li::before{
  content:"";position:absolute;left:0;top:.68rem;width:10px;height:10px;border-radius:999px;
  background: linear-gradient(135deg, var(--pks-orange), var(--pks-orange-2));
  box-shadow: 0 0 0 4px rgba(245,130,32,.12);
}

/* kinerja stats (consistent with home cards) */
.kinerja{
  margin-top: 16px;
  display:grid;
  grid-template-columns: repeat(4, minmax(0,1fr));
  gap: 14px;
}
@media(max-width:992px){.kinerja{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.kinerja{grid-template-columns:1fr}}

.kstat{
  border-radius: var(--radius-lg);
  background: rgba(255,255,255,.90);
  border: 1px solid var(--line);
  padding: 18px 16px;
  text-align:center;
  box-shadow: var(--shadow-soft);
  transition: transform .35s var(--ease), border-color .35s var(--ease), box-shadow .35s var(--ease);
  opacity:0;
  transform: translateY(14px);
}
.kstat.in{opacity:1;transform:translateY(0)}
.kstat:hover{
  transform: translateY(-6px);
  border-color: rgba(245,130,32,.35);
  box-shadow: 0 18px 45px rgba(0,0,0,.12);
}
.knum{
  font-weight: 950;
  letter-spacing: -0.6px;
  font-size: 2.05rem;
  line-height: 1.1;
  color: var(--pks-orange);
}
.klabel{margin-top:6px;font-size:.92rem;color: var(--muted);font-weight:900}

/* reduced motion */
@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{
    animation-duration:.01ms !important;
    animation-iteration-count:1 !important;
    transition-duration:.01ms !important;
    scroll-behavior:auto !important;
  }
}
</style>

{{-- ================= HERO ================= --}}
<section class="about-hero">
  <div class="container-xl">
    <div class="hero-grid reveal">
      <div>
        <div class="hero-badge"><span class="dot"></span> Tentang Saya</div>
        <h1 class="hero-title">Mengabdi untuk <span>Rakyat</span> dengan kerja nyata</h1>
        <p class="hero-sub">
          Mengawal aspirasi, memperjuangkan kebijakan yang adil, dan mendorong pembangunan yang berkelanjutan
          untuk kesejahteraan masyarakat.
        </p>
      </div>

      <div class="hero-mini">
        <div class="mini-row">
          <div class="mini-ic" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M12 22s8-4 8-10V6l-8-3-8 3v6c0 6 8 10 8 10z"></path>
              <path d="M12 14s-2-1.5-3-3a2 2 0 0 1 3-2 2 2 0 0 1 3 2c-1 1.5-3 3-3 3z"></path>
            </svg>
          </div>
          <div>
            <p class="mini-t">Amanah & Transparan</p>
            <p class="mini-v">Komitmen pada integritas, akuntabilitas, dan pelayanan publik.</p>
          </div>
        </div>

        <div class="mini-row">
          <div class="mini-ic" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M8 12l2-2a2 2 0 0 1 3 0l1 1"></path>
              <path d="M2 12l5-5 4 4-5 5H2z"></path>
              <path d="M22 12l-5-5-4 4 5 5h4z"></path>
              <path d="M9 13l1 1a2 2 0 0 0 3 0l1-1"></path>
            </svg>
          </div>
          <div>
            <p class="mini-t">Dekat dengan Masyarakat</p>
            <p class="mini-v">Menyerap aspirasi, hadir di lapangan, dan menindaklanjuti kebutuhan warga.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= CONTENT ================= --}}
<section class="section alt">
  <div class="container-xl">

    <div class="profile">
      {{-- LEFT --}}
      <div class="card reveal">
        <div class="media">
          <img
            class="avatar"
            src="{{ asset('foto/pakAbdullah.jpeg') }}"
            alt="H. Abdullah"
            loading="lazy"
            onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=H+Abdullah&size=900';"
          >
          <div class="badge">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M12 2l3 3 4 .5-2 3.5.8 4.2L12 15l-5.8-1.8.8-4.2-2-3.5 4-.5 3-3z"></path>
              <path d="M8.5 12l2 2 5-5"></path>
            </svg>
            Profil Resmi
          </div>
        </div>

        <div class="quick">
          <div class="qrow">
            <div class="qic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M12 22s7-5 7-12a7 7 0 0 0-14 0c0 7 7 12 7 12z"></path>
                <path d="M12 10.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"></path>
              </svg>
            </div>
            <div>
              <p class="qt">Domisili</p>
              <p class="qv">Riau</p>
            </div>
          </div>

          <div class="qrow">
            <div class="qic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M16 11a4 4 0 1 0-8 0"></path>
                <path d="M3 22a7 7 0 0 1 18 0"></path>
                <path d="M19 8a3 3 0 1 0-3-3"></path>
              </svg>
            </div>
            <div>
              <p class="qt">Daerah Pemilihan</p>
              <p class="qv">Riau 6 (Siak • Pelalawan)</p>
            </div>
          </div>

          <div class="qrow">
            <div class="qic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M12 3v18"></path>
                <path d="M7 6h10"></path>
                <path d="M6 6l-3 6h6l-3-6z"></path>
                <path d="M18 6l-3 6h6l-3-6z"></path>
                <path d="M8 21h8"></path>
              </svg>
            </div>
            <div>
              <p class="qt">Komisi</p>
              <p class="qv">Komisi III DPRD Riau</p>
            </div>
          </div>
        </div>
      </div>

      {{-- RIGHT --}}
      <div class="card right-card reveal">
        <h2 class="name">H. Abdullah M.Pd.</h2>
        <div class="role">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M9 6V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1"></path>
            <path d="M4 7h16v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7z"></path>
            <path d="M4 12h16"></path>
          </svg>
          Anggota DPRD Riau 2024–2029
        </div>

        <div class="hr"></div>

        <p class="bio">
          <strong>H. Abdullah M.Pd.</strong> adalah legislator yang tumbuh dari kepercayaan masyarakat Riau.
          Berpegang pada nilai keadilan dan kesejahteraan, beliau aktif menyerap aspirasi warga,
          memastikan kebijakan tepat sasaran, dan menghadirkan hasil yang nyata.
        </p>

        <div class="bio-grid">
          <div class="bio-item">
            <div class="bio-ic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M8 3v3M16 3v3"></path>
                <path d="M4 7h16"></path>
                <path d="M5 7v14h14V7"></path>
              </svg>
            </div>
            <div class="bio-t">
              <label>Lahir</label>
              <p>Dumai, 23 Mei 1979</p>
            </div>
          </div>

          <div class="bio-item">
            <div class="bio-ic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M12 3l10 6-10 6L2 9l10-6z"></path>
                <path d="M6 12v5c0 2 12 2 12 0v-5"></path>
              </svg>
            </div>
            <div class="bio-t">
              <label>Pendidikan</label>
              <p>Magister Pendidikan (M.Pd.)</p>
            </div>
          </div>

          <div class="bio-item">
            <div class="bio-ic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M9 18l-6 3V6l6-3 6 3 6-3v15l-6 3-6-3z"></path>
                <path d="M9 3v15"></path>
                <path d="M15 6v15"></path>
              </svg>
            </div>
            <div class="bio-t">
              <label>Daerah Pemilihan</label>
              <p>Riau 6 (Siak • Pelalawan)</p>
            </div>
          </div>

          <div class="bio-item">
            <div class="bio-ic" aria-hidden="true">
              <svg viewBox="0 0 24 24">
                <path d="M14 9l-4-4 2-2 4 4-2 2z"></path>
                <path d="M3 21l7-7"></path>
                <path d="M15 10l7 7-2 2-7-7 2-2z"></path>
              </svg>
            </div>
            <div class="bio-t">
              <label>Komisi</label>
              <p>Komisi III DPRD Riau</p>
            </div>
          </div>
        </div>

        <div class="section-title">Arah Perjuangan</div>
        <p class="section-sub">
          Fokus pada kebijakan pro-rakyat, tata kelola yang bersih, serta pembangunan daerah yang merata dan berkelanjutan.
        </p>

        <div class="vm">
          <div class="vm-card">
            <div class="vm-head">
              <div class="vm-ic" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"></path>
                  <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>
                </svg>
              </div>
              <div>
                <h3>Visi</h3>
                <div class="small">Pandangan besar untuk pelayanan publik</div>
              </div>
            </div>
            <p>Menjadi wakil rakyat yang amanah, profesional, dan berintegritas.</p>
          </div>

          <div class="vm-card">
            <div class="vm-head">
              <div class="vm-ic" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path d="M12 3a9 9 0 1 0 9 9"></path>
                  <path d="M12 7a5 5 0 1 0 5 5"></path>
                  <path d="M12 12l8-8"></path>
                </svg>
              </div>
              <div>
                <h3>Misi</h3>
                <div class="small">Langkah nyata untuk hasil nyata</div>
              </div>
            </div>
            <ul>
              <li>Memperjuangkan kebijakan yang berpihak pada masyarakat.</li>
              <li>Mengawal transparansi dan akuntabilitas pemerintahan.</li>
              <li>Menyerap dan menindaklanjuti aspirasi secara berkelanjutan.</li>
            </ul>
          </div>
        </div>

        <div class="section-title">Ringkasan Kinerja</div>
        <p class="section-sub">Beberapa capaian utama sebagai bentuk komitmen pelayanan publik.</p>

        {{-- NOTE: id beda, jangan pakai #stats lagi --}}
        <div class="kinerja" id="kinerja">
          <div class="kstat">
            <div class="knum stat-num" data-target="15" data-suffix="+">0</div>
            <div class="klabel">Tahun Pengabdian</div>
          </div>
          <div class="kstat">
            <div class="knum stat-num" data-target="1250" data-suffix="+">0</div>
            <div class="klabel">Aspirasi Tersalurkan</div>
          </div>
          <div class="kstat">
            <div class="knum stat-num" data-target="500" data-suffix="+">0</div>
            <div class="klabel">Kunjungan Lapangan</div>
          </div>
          <div class="kstat">
            <div class="knum stat-num" data-target="98" data-suffix="%">0</div>
            <div class="klabel">Tingkat Kehadiran</div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Reveal (same behavior as home)
  const io = new IntersectionObserver((entries, obs) => {
    entries.forEach(en => {
      if (en.isIntersecting) {
        en.target.classList.add('animate-in');
        obs.unobserve(en.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '60px' });

  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // Kinerja counter (same style as home)
  const kinerja = document.querySelector('#kinerja');
  const cards = document.querySelectorAll('#kinerja .kstat');
  const nums  = document.querySelectorAll('#kinerja .stat-num');
  let done = false;

  const animate = (el) => {
    const target = Number(el.dataset.target || 0);
    const suffix = el.dataset.suffix || '';
    const duration = 1400;
    const start = performance.now();

    const tick = (now) => {
      const p = Math.min((now - start) / duration, 1);
      const val = Math.floor(target * p);
      el.textContent = val.toLocaleString('id-ID');
      if (p < 1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString('id-ID') + suffix;
    };
    requestAnimationFrame(tick);
  };

  const co = new IntersectionObserver((entries) => {
    entries.forEach(en => {
      if (en.isIntersecting && !done) {
        done = true;
        cards.forEach((c, i) => setTimeout(() => c.classList.add('in'), i * 90));
        nums.forEach((n, i) => setTimeout(() => animate(n), i * 90));
      }
    });
  }, { threshold: 0.45 });

  if (kinerja) co.observe(kinerja);
});
</script>
@endsection
