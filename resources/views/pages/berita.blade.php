@extends('layouts.app')
@section('title', 'Berita & Informasi')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ ('css/style.css') }}">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --orange:#F58220;
  --orange2:#FF9A3D;
  --black:#0F1115;
  --black2:#151922;
  --white:#ffffff;

  --text:#10131A;
  --muted:#667085;

  --soft:#F6F7FB;
  --line: rgba(16,19,26,.12);

  --r-xl:28px;
  --r-lg:20px;
  --r-md:16px;

  --shadow: 0 22px 60px rgba(0,0,0,.14);
  --shadow-soft: 0 12px 32px rgba(0,0,0,.09);

  --ease: cubic-bezier(.4,0,.2,1);
}
body{font-family:'Inter',system-ui,-apple-system,Segoe UI,sans-serif;color:var(--text);background:var(--white);line-height:1.65}
.container{max-width:1180px;margin:0 auto;padding:0 22px}

/* HERO */
.news-hero{
  position:relative;overflow:hidden;
  padding: 86px 0 52px;
  background:
    radial-gradient(circle at 15% 30%, rgba(245,130,32,.24) 0%, transparent 58%),
    radial-gradient(circle at 85% 30%, rgba(245,130,32,.14) 0%, transparent 50%),
    linear-gradient(180deg, var(--black) 0%, var(--black2) 100%);
  color:#fff;
}
.news-hero::before{
  content:"";position:absolute;inset:-130px;
  background: radial-gradient(circle at 40% 0%, rgba(255,255,255,.10) 0%, transparent 55%);
  pointer-events:none;
}
.hero-grid{
  position:relative;z-index:1;
  display:grid;
  grid-template-columns: 1.12fr .88fr;
  gap: 22px;
  align-items:end;
}
.kicker{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 14px;border-radius:999px;
  background: rgba(245,130,32,.14);
  border: 1px solid rgba(245,130,32,.28);
  color: rgba(255,255,255,.92);
  font-weight: 900;letter-spacing:.8px;text-transform:uppercase;font-size:.86rem;
}
.kicker .dot{
  width:10px;height:10px;border-radius:50%;
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  box-shadow: 0 0 0 5px rgba(245,130,32,.12);
}
.hero-title{
  margin:14px 0 10px;
  font-weight:900;letter-spacing:-1.1px;
  font-size: clamp(2.1rem, 3.2vw, 3.25rem);
  line-height:1.06;
}
.hero-title span{
  background: linear-gradient(135deg, var(--orange), var(--orange2));
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.hero-sub{
  margin:0;
  color: rgba(255,255,255,.82);
  font-size:1.05rem;
  line-height:1.9;
  max-width:70ch;
}
.hero-mini{
  background: rgba(255,255,255,.08);
  border: 1px solid rgba(255,255,255,.14);
  border-radius: var(--r-xl);
  padding: 18px;
  backdrop-filter: blur(12px);
  box-shadow: 0 18px 45px rgba(0,0,0,.22);
}
.mini-row{display:flex;gap:12px;padding:10px 8px;align-items:flex-start}
.mini-row + .mini-row{border-top:1px solid rgba(255,255,255,.10);margin-top:8px;padding-top:14px}
.mini-ic{
  width:44px;height:44px;border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  background: rgba(245,130,32,.14);
  border: 1px solid rgba(245,130,32,.24);
  flex:0 0 auto;
}
.mini-ic i{color:var(--orange)}
.mini-t{margin:0 0 4px;font-weight:900;color:rgba(255,255,255,.94)}
.mini-v{margin:0;color:rgba(255,255,255,.78);line-height:1.65}

/* MAIN */
.news-wrap{background:var(--soft);padding:26px 0 96px}

/* Toolbar */
.toolbar{
  display:flex;gap:14px;justify-content:space-between;align-items:center;flex-wrap:wrap;
  margin:18px 0;
}
.count-pill{
  display:inline-flex;align-items:center;gap:10px;
  padding:10px 12px;border-radius:999px;background:#fff;
  border:1px solid rgba(16,19,26,.10);
  box-shadow: var(--shadow-soft);
  font-weight:900;color:var(--black);
}
.count-pill i{color:var(--orange)}
.search{
  position:relative;min-width:280px;flex:1 1 380px;max-width:520px;
}
.search input{
  width:100%;
  border-radius:999px;border:1px solid rgba(16,19,26,.14);
  background:#fff;padding:12px 44px 12px 44px;outline:none;
  transition:border-color .25s var(--ease), box-shadow .25s var(--ease);
  box-shadow: var(--shadow-soft);
}
.search input:focus{border-color:rgba(245,130,32,.55);box-shadow:0 0 0 4px rgba(245,130,32,.18)}
.search .ic{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:rgba(16,19,26,.55)}
.search .hint{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:rgba(16,19,26,.38);font-size:.85rem;font-weight:700}

/* Grid */
.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}

/* Card */
.card{
  background:#fff;border:1px solid rgba(16,19,26,.10);
  border-radius:var(--r-xl);box-shadow:var(--shadow-soft);
  overflow:hidden;display:flex;flex-direction:column;min-height:100%;
  transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease);
}
.card:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:rgba(245,130,32,.22)}

.media{position:relative;height:210px;overflow:hidden;background:linear-gradient(135deg,var(--black) 0%, var(--black2) 100%)}
.media img{width:100%;height:100%;object-fit:cover;display:block;transform:scale(1.02);transition:transform .55s var(--ease), opacity .25s ease}
.card:hover .media img{transform:scale(1.08)}

.overlay{
  position:absolute;inset:0;
  background: linear-gradient(to top, rgba(0,0,0,.78) 0%, rgba(0,0,0,.00) 55%);
  display:flex;align-items:flex-end;justify-content:space-between;
  padding:14px;gap:10px;
}
.badge{
  display:inline-flex;align-items:center;gap:8px;
  padding:8px 12px;border-radius:999px;
  background: rgba(255,255,255,.92);
  color: var(--black);
  font-weight:900;font-size:.82rem;
}
.badge i{color:var(--orange)}
.date{
  display:inline-flex;align-items:center;gap:8px;
  padding:8px 12px;border-radius:999px;
  background: rgba(15,17,21,.55);
  border: 1px solid rgba(255,255,255,.14);
  color: rgba(255,255,255,.92);
  font-weight:800;font-size:.82rem;
  backdrop-filter: blur(10px);
}
.date i{color:var(--orange)}

.body{padding:18px;display:flex;flex-direction:column;gap:10px;flex:1 1 auto}
.title{
  font-weight:900;letter-spacing:-.3px;font-size:1.15rem;line-height:1.35;color:var(--black);
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.excerpt{
  color:var(--muted);line-height:1.85;font-size:.98rem;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.read{
  margin-top:auto;
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  width:100%;
  padding:12px 14px;border-radius:14px;
  text-decoration:none;font-weight:900;
  border:1px solid rgba(16,19,26,.12);
  background: linear-gradient(135deg, rgba(245,130,32,.12) 0%, rgba(245,130,32,.06) 100%);
  color:var(--black);
  transition: transform .25s var(--ease), box-shadow .25s var(--ease), border-color .25s var(--ease), background .25s var(--ease);
}
.read i{color:var(--orange)}
.read:hover{
  transform:translateY(-2px);
  border-color:rgba(245,130,32,.30);
  box-shadow:0 16px 40px rgba(0,0,0,.10);
  background: linear-gradient(135deg, rgba(245,130,32,.18) 0%, rgba(245,130,32,.10) 100%);
}

/* Empty */
.empty{
  grid-column:1/-1;background:#fff;border:1px solid rgba(16,19,26,.10);
  border-radius:var(--r-xl);box-shadow:var(--shadow-soft);
  padding:52px 18px;text-align:center;
}
.empty i{font-size:3.2rem;color:rgba(245,130,32,.35)}
.empty h3{margin:14px 0 8px;font-weight:900;letter-spacing:-.4px;color:var(--black)}
.empty p{margin:0 auto;max-width:520px;color:var(--muted);line-height:1.9}

@media (max-width:1024px){
  .grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .hero-grid{grid-template-columns:1fr}
}
@media (max-width:640px){
  .news-hero{padding:72px 0 44px}
  .grid{grid-template-columns:1fr}
  .media{height:200px}
  .search{min-width:100%;max-width:100%}
}
</style>
@endpush

@section('content')

<section class="news-hero">
  <div class="container">
    <div class="hero-grid">
      <div>
        <div class="kicker"><span class="dot"></span> Berita Resmi</div>
        <h1 class="hero-title">Berita & <span>Informasi</span></h1>
        <p class="hero-sub">
          Update kegiatan, program, dan informasi resmi—disajikan ringkas, rapi, dan mudah dibaca.
        </p>
      </div>

      <div class="hero-mini">
        <div class="mini-row">
          <div class="mini-ic"><i class="fa-solid fa-bolt"></i></div>
          <div>
            <p class="mini-t">Update Terkini</p>
            <p class="mini-v">Informasi dipublikasikan secara berkala dan transparan.</p>
          </div>
        </div>
        <div class="mini-row">
          <div class="mini-ic"><i class="fa-solid fa-circle-check"></i></div>
          <div>
            <p class="mini-t">Sumber Resmi</p>
            <p class="mini-v">Konten berasal dari kanal komunikasi resmi tim/admin.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="news-wrap">
  <div class="container">

    <div class="toolbar">
      <div class="count-pill">
        <i class="fa-solid fa-newspaper"></i>
        <span>Total: {{ is_countable($berita) ? count($berita) : 0 }} Berita</span>
      </div>

      <div class="search" role="search" aria-label="Cari berita">
        <i class="fa-solid fa-magnifying-glass ic"></i>
        <input id="searchInput" type="text" placeholder="Cari judul / kata kunci..." autocomplete="off">
        <span class="hint">Ctrl + K</span>
      </div>
    </div>

    <div class="grid" id="newsGrid">
      @forelse($berita as $item)
        <article class="card news-item"
                 data-title="{{ strtolower($item->judul ?? '') }}"
                 data-text="{{ strtolower(strip_tags($item->ringkas ?? '')) }}">

          <div class="media">
            @if($item->foto)
              <img src="{{ asset('storage/'.$item->foto) }}"
                   alt="{{ e($item->judul) }}"
                   loading="lazy"
                   onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=&quot;http://www.w3.org/2000/svg&quot; width=&quot;1200&quot; height=&quot;700&quot; viewBox=&quot;0 0 1200 700&quot;><defs><linearGradient id=&quot;g&quot; x1=&quot;0&quot; y1=&quot;0&quot; x2=&quot;1&quot; y2=&quot;1&quot;><stop offset=&quot;0&quot; stop-color=&quot;%230F1115&quot;/><stop offset=&quot;1&quot; stop-color=&quot;%23151922&quot;/></linearGradient></defs><rect width=&quot;1200&quot; height=&quot;700&quot; fill=&quot;url(%23g)&quot;/><text x=&quot;50%&quot; y=&quot;50%&quot; fill=&quot;%23ffffff&quot; font-family=&quot;Inter, Arial&quot; font-size=&quot;34&quot; text-anchor=&quot;middle&quot; dy=&quot;.3em&quot; opacity=&quot;.85&quot;>Berita</text></svg>';">
            @else
              <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='1200' height='700' viewBox='0 0 1200 700'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='%230F1115'/><stop offset='1' stop-color='%23151922'/></linearGradient></defs><rect width='1200' height='700' fill='url(%23g)'/><text x='50%25' y='50%25' fill='white' font-family='Inter, Arial' font-size='34' text-anchor='middle' dy='.3em' opacity='.85'>Berita</text></svg>"
                   alt="Berita"
                   loading="lazy">
            @endif

            <div class="overlay">
              <span class="badge"><i class="fa-solid fa-bolt"></i> Update</span>
              <span class="date"><i class="fa-solid fa-calendar-days"></i> {{ $item->created_at?->format('d M Y') }}</span>
            </div>
          </div>

          <div class="body">
            <h3 class="title">{{ e($item->judul) }}</h3>
            <p class="excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($item->ringkas ?? ''), 160) }}</p>

            {{-- pindah halaman detail --}}
            <a class="read" href="{{ route('berita.detail', $item->id) }}">
              <i class="fa-solid fa-arrow-right-long"></i>
              <span>Baca Detail</span>
            </a>
          </div>
        </article>
      @empty
        <div class="empty">
          <i class="fa-regular fa-folder-open"></i>
          <h3>Belum Ada Berita</h3>
          <p>Informasi terbaru akan ditampilkan di sini. Silakan kembali lagi nanti.</p>
        </div>
      @endforelse
    </div>

  </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('searchInput');
  const items = Array.from(document.querySelectorAll('.news-item'));

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      input?.focus();
    }
  });

  const applyFilter = () => {
    const q = (input.value || '').trim().toLowerCase();
    items.forEach(card => {
      const t = card.dataset.title || '';
      const x = card.dataset.text || '';
      const ok = !q || t.includes(q) || x.includes(q);
      card.style.display = ok ? '' : 'none';
    });
  };

  input?.addEventListener('input', applyFilter);
});
</script>
@endpush

@endsection
