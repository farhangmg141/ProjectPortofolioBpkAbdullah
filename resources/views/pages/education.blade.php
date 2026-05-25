@extends('layouts.app')

@section('title', 'Kontak - H. Abdullah')

@section('content')
<style>
:root{
  --orange:#F58220;
  --orange2:#FF9A3D;
  --black:#0F1115;

  --text:#10131A;
  --muted:#667085;

  --bg:#ffffff;
  --soft:#F6F7FB;
  --line: rgba(16,19,26,.12);

  --r-2xl: 28px;
  --r-xl: 22px;
  --r-lg: 18px;
  --r-md: 14px;

  --shadow: 0 18px 48px rgba(0,0,0,.10);
  --shadow-soft: 0 12px 28px rgba(0,0,0,.08);

  --ease: cubic-bezier(.4,0,.2,1);
}

*{box-sizing:border-box}
.container-xl{max-width:1100px;margin:0 auto;padding:0 18px}

.contact-wrap{
  background: radial-gradient(1200px 520px at 10% 0%, rgba(245,130,32,.10), transparent 55%),
              radial-gradient(900px 420px at 88% 8%, rgba(255,154,61,.08), transparent 55%),
              var(--soft);
  padding: 56px 0 92px;
}

.head{
  position:relative;
  overflow:hidden;
  border-radius: var(--r-2xl);
  padding: 26px 22px;
  color:#fff;
  background:
    radial-gradient(900px 520px at 12% 18%, rgba(245,130,32,.26), transparent 56%),
    radial-gradient(820px 440px at 92% 0%, rgba(255,154,61,.14), transparent 56%),
    linear-gradient(180deg, var(--black), #151922);
  box-shadow: var(--shadow);
  margin-bottom: 16px;
}

.head::after{
  content:"";
  position:absolute; inset:0;
  background: linear-gradient(90deg, rgba(255,255,255,.06) 0%, rgba(255,255,255,0) 35%, rgba(255,255,255,.06) 100%);
  pointer-events:none;
}

.badge{
  position:relative;
  z-index:1;
  display:inline-flex;align-items:center;gap:10px;
  padding: 9px 12px;
  border-radius: 999px;
  background: rgba(245,130,32,.16);
  border: 1px solid rgba(245,130,32,.28);
  font-weight: 900;
  letter-spacing: .9px;
  font-size: .82rem;
  text-transform: uppercase;
}
.badge .dot{
  width:10px;height:10px;border-radius:50%;
  background: linear-gradient(135deg,var(--orange),var(--orange2));
  box-shadow:0 0 0 5px rgba(245,130,32,.12);
}

.h1{
  position:relative;
  z-index:1;
  margin: 10px 0 6px;
  font-size: clamp(1.55rem, 3.4vw, 2.30rem);
  font-weight: 950;
  letter-spacing: -0.7px;
  line-height: 1.12;
}
.sub{
  position:relative;
  z-index:1;
  margin:0;
  color: rgba(255,255,255,.86);
  line-height: 1.85;
  max-width: 72ch;
}

.grid{
  display:grid;
  grid-template-columns: 1.05fr .95fr;
  gap: 14px;
  align-items:start;
}
@media(max-width: 920px){
  .grid{grid-template-columns:1fr}
}

.card{
  background:#fff;
  border: 1px solid var(--line);
  border-radius: var(--r-2xl);
  box-shadow: var(--shadow);
  padding: 18px;
}

.card .card-top{
  display:flex;justify-content:space-between;align-items:flex-start;gap:10px;
  margin-bottom: 12px;
}
.card h3{
  margin:0;
  font-size: 1.12rem;
  font-weight: 950;
  letter-spacing: -0.2px;
}
.card p.topmuted{
  margin: 4px 0 0;
  color: var(--muted);
  line-height: 1.75;
  font-weight: 650;
  font-size: .95rem;
}

/* chips kategori */
.chips{
  display:flex;flex-wrap:wrap;gap:8px;
  margin: 8px 0 14px;
}
.chip{
  border:1px solid rgba(16,19,26,.12);
  background:#fff;
  border-radius:999px;
  padding:8px 10px;
  font-weight:900;
  font-size:.84rem;
  cursor:pointer;
  transition: transform .2s var(--ease), border-color .2s var(--ease), box-shadow .2s var(--ease);
  user-select:none;
}
.chip:hover{ transform: translateY(-1px); border-color: rgba(245,130,32,.30); box-shadow: var(--shadow-soft); }
.chip.active{
  border-color: rgba(245,130,32,.38);
  background: rgba(245,130,32,.10);
}

/* form */
.formgrid{
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
@media(max-width: 640px){
  .formgrid{grid-template-columns:1fr}
}

.field{display:flex;flex-direction:column;gap:8px;margin-bottom:12px}
.label{
  font-weight: 950;
  font-size: .92rem;
  color: var(--text);
  display:flex; align-items:center; justify-content:space-between;
}
.req{
  font-size:.82rem;
  color: rgba(239,68,68,.85);
  font-weight: 950;
}

.input,.textarea{
  width:100%;
  border: 1px solid rgba(16,19,26,.14);
  border-radius: var(--r-lg);
  padding: 12px 12px;
  outline:none;
  background:#fff;
  font-weight: 700;
  transition:border-color .22s var(--ease), box-shadow .22s var(--ease), transform .22s var(--ease);
}
.textarea{min-height:150px;resize:none;line-height:1.75}
.input:focus,.textarea:focus{
  border-color: rgba(245,130,32,.58);
  box-shadow: 0 0 0 4px rgba(245,130,32,.16);
}
.is-invalid{
  border-color: rgba(239,68,68,.55) !important;
  box-shadow: 0 0 0 4px rgba(239,68,68,.12) !important;
}

.helper{
  display:flex;justify-content:space-between;gap:10px;
  color: rgba(16,19,26,.55);
  font-weight: 850;
  font-size: .85rem;
}

/* actions */
.actions{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin-top: 14px;
}
.btnx{
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  padding: 12px 14px;
  border-radius: 999px;
  border: 1px solid transparent;
  font-weight: 950;
  cursor:pointer;
  text-decoration:none;
  transition: transform .22s var(--ease), box-shadow .22s var(--ease), border-color .22s var(--ease), opacity .2s var(--ease);
  user-select:none;
}
.btnx:active{transform:translateY(0)}
.btnx-primary{
  background: linear-gradient(135deg,var(--orange),var(--orange2));
  color:#151922;
  box-shadow: 0 14px 32px rgba(245,130,32,.22);
}
.btnx-primary:hover{transform:translateY(-2px);box-shadow:0 18px 44px rgba(245,130,32,.30)}
.btnx-ghost{
  background:#fff;
  border-color: rgba(16,19,26,.14);
  color:#151922;
}
.btnx-ghost:hover{transform:translateY(-2px);border-color: rgba(245,130,32,.35);box-shadow: var(--shadow-soft)}
.btnx-full{min-width: 190px}
@media(max-width:640px){
  .btnx{width:100%}
  .btnx-full{min-width:0}
}

/* alerts */
.alert{
  border-radius: 18px;
  padding: 12px 14px;
  margin-bottom: 12px;
  border: 1px solid rgba(16,19,26,.10);
  background: #fff;
  font-weight: 850;
}
.alert-success{border-color: rgba(16,185,129,.30)}
.alert-error{border-color: rgba(239,68,68,.30)}
.small{
  margin-top: 10px;
  color: var(--muted);
  font-size: .92rem;
  line-height:1.7;
}

/* side info */
.info{
  background: linear-gradient(135deg, rgba(245,130,32,.10), rgba(255,154,61,.06));
  border: 1px solid rgba(245,130,32,.18);
}
.infobox{
  display:flex;gap:12px;align-items:flex-start;
  padding: 14px;
  border-radius: 18px;
  background:#fff;
  border: 1px solid rgba(16,19,26,.10);
  box-shadow: var(--shadow-soft);
}
.infobox + .infobox{margin-top:10px}

.ico{
  width:46px;height:46px;border-radius: 16px;
  display:grid;place-items:center;
  background: rgba(245,130,32,.10);
  border: 1px solid rgba(245,130,32,.18);
  flex:0 0 auto;
}
.ico svg{width:22px;height:22px;stroke: var(--orange);fill:none;stroke-width:2}
.ititle{margin:0 0 2px;font-weight:950}
.ivalue{margin:0;color: var(--muted);line-height:1.6;font-weight:750}

.copybtn{
  margin-top:10px;
  display:inline-flex;align-items:center;gap:8px;
  padding:9px 12px;border-radius:999px;
  border:1px solid rgba(16,19,26,.12);
  background:#fff;
  font-weight:950;
  cursor:pointer;
  transition: transform .2s var(--ease), border-color .2s var(--ease), box-shadow .2s var(--ease);
}
.copybtn:hover{transform:translateY(-1px);border-color: rgba(245,130,32,.30);box-shadow: var(--shadow-soft)}
.toast{
  display:none;
  margin-top:10px;
  padding:10px 12px;
  border-radius:14px;
  border:1px solid rgba(16,185,129,.25);
  background: rgba(16,185,129,.08);
  font-weight:950;
}
.toast.show{display:block}

/* reduce motion */
@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{transition-duration:.01ms !important;scroll-behavior:auto !important;}
}
</style>

@php
  $waNumber = '6281275403737';
  $emailTo  = 'abdullah122325@gmail.com';
@endphp

<section class="contact-wrap">
  <div class="container-xl">

    <div class="head">
      <span class="badge"><span class="dot"></span> Kontak Resmi</span>
      <div class="h1">Hubungi H. Abdullah M.Pd.</div>
      <p class="sub">Sampaikan pertanyaan, masukan, atau aspirasi Anda. Kami akan merespons secara profesional.</p>
    </div>

    <div class="grid">

      {{-- FORM --}}
      <div class="card">
        <div class="card-top">
          <div>
            <h3>Kirim Pesan</h3>
            <p class="topmuted">Isi data singkat di bawah. Maksimal 2000 karakter.</p>
          </div>
        </div>

        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-error">
            <div><strong>Periksa lagi:</strong></div>
            <ul style="margin:8px 0 0 18px;">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- chips kategori (fitur berguna) --}}
        <div class="chips" aria-label="Kategori cepat">
          <button type="button" class="chip" data-chip="Infrastruktur">Infrastruktur</button>
          <button type="button" class="chip" data-chip="Pendidikan">Pendidikan</button>
          <button type="button" class="chip" data-chip="Kesehatan">Kesehatan</button>
          <button type="button" class="chip" data-chip="UMKM">UMKM</button>
          <button type="button" class="chip" data-chip="Aspirasi">Aspirasi</button>
        </div>

        <form method="POST" action="{{ route('kontak.kirim') }}" id="contactForm" novalidate>
          @csrf

          <div class="formgrid">
            <div class="field">
              <label class="label" for="nama">Nama <span class="req">*</span></label>
              <input class="input" id="nama" name="nama" type="text"
                     value="{{ old('nama') }}" placeholder="Nama lengkap" required maxlength="120">
            </div>

            <div class="field">
              <label class="label" for="email">Email <span class="req">*</span></label>
              <input class="input" id="email" name="email" type="email"
                     value="{{ old('email') }}" placeholder="nama@email.com" required maxlength="160">
            </div>

            <div class="field">
              <label class="label" for="hp">No. HP / WhatsApp</label>
              <input class="input" id="hp" name="hp" type="text"
                     value="{{ old('hp') }}" placeholder="081275403737" maxlength="30">
            </div>

            <div class="field">
              <label class="label" for="subjek">Subjek</label>
              <input class="input" id="subjek" name="subjek" type="text"
                     value="{{ old('subjek') }}" placeholder="Contoh: Infrastruktur / Pendidikan" maxlength="160">
            </div>
          </div>

          <div class="field">
            <label class="label" for="pesan">Pesan <span class="req">*</span></label>
            <textarea class="textarea" id="pesan" name="pesan" required maxlength="2000"
                      placeholder="Tulis pesan Anda...">{{ old('pesan') }}</textarea>
            <div class="helper">
              <span id="msgHint">Tulis dengan jelas dan sopan.</span>
              <span><span id="charCount">0</span>/2000</span>
            </div>
          </div>

          @php
            $waText = "Assalamu'alaikum, saya ingin menghubungi H. Abdullah M.Pd.\n\n"
                    . "Nama: " . (old('nama') ?? '') . "\n"
                    . "Email: " . (old('email') ?? '') . "\n"
                    . "HP: " . (old('hp') ?? '') . "\n"
                    . "Subjek: " . (old('subjek') ?? '') . "\n\n"
                    . "Pesan:\n" . (old('pesan') ?? '');
            $waLink = "https://wa.me/{$waNumber}?text=" . urlencode($waText);

            $emailSubject = "Pesan Kontak Website - " . ((old('subjek') ?: 'Aspirasi'));
            $emailBody = "Assalamu'alaikum,\n\n"
                       . "Nama: " . (old('nama') ?? '') . "\n"
                       . "Email: " . (old('email') ?? '') . "\n"
                       . "HP: " . (old('hp') ?? '') . "\n"
                       . "Subjek: " . (old('subjek') ?? '') . "\n\n"
                       . "Pesan:\n" . (old('pesan') ?? '') . "\n";
            $mailto = "mailto:{$emailTo}?subject=" . rawurlencode($emailSubject) . "&body=" . rawurlencode($emailBody);
          @endphp

          <div class="actions">
            <button class="btnx btnx-primary btnx-full" type="submit">Kirim Pesan</button>
            <a class="btnx btnx-ghost btnx-full" target="_blank" rel="noopener" href="{{ $waLink }}">WhatsApp Resmi</a>
            <a class="btnx btnx-ghost btnx-full" href="{{ $mailto }}">Email Resmi</a>
          </div>

          <div class="small">
            Dengan mengirim pesan, data Anda akan disimpan untuk tindak lanjut sesuai kebijakan privasi.
          </div>
        </form>
      </div>

      {{-- INFO --}}
      <div class="card info">
        <div class="card-top">
          <div>
            <h3>Info Kontak</h3>
            <p class="topmuted">Pilih cara tercepat untuk menghubungi.</p>
          </div>
        </div>

        <div class="infobox">
          <div class="ico" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 3 5.2 2 2 0 0 1 5 3h3a2 2 0 0 1 2 1.7l.5 2.5a2 2 0 0 1-.6 1.8l-1.4 1.4a16 16 0 0 0 6.6 6.6l1.4-1.4a2 2 0 0 1 1.8-.6l2.5.5A2 2 0 0 1 22 16.9z"/>
            </svg>
          </div>
          <div>
            <p class="ititle">WhatsApp</p>
            <p class="ivalue">+62 812-7540-3737</p>
            <a class="btnx btnx-ghost" style="margin-top:10px" target="_blank" rel="noopener"
               href="https://wa.me/{{ $waNumber }}?text={{ urlencode("Assalamu'alaikum, saya ingin menghubungi H. Abdullah M.Pd.") }}">
              Chat Sekarang
            </a>
            <button class="copybtn" type="button" id="copyWaBtn">Copy Nomor</button>
            <div class="toast" id="copyToast">Nomor WhatsApp disalin ✅</div>
          </div>
        </div>

        <div class="infobox">
          <div class="ico" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M4 4h16v16H4z"/>
              <path d="M4 6l8 7 8-7"/>
            </svg>
          </div>
          <div>
            <p class="ititle">Email</p>
            <p class="ivalue">{{ $emailTo }}</p>
            <a class="btnx btnx-ghost" style="margin-top:10px" href="mailto:{{ $emailTo }}">Kirim Email</a>
          </div>
        </div>

        <div class="small">Untuk hal mendesak, gunakan WhatsApp.</div>
      </div>

    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const nama = document.getElementById('nama');
  const email = document.getElementById('email');
  const pesan = document.getElementById('pesan');
  const subjek = document.getElementById('subjek');
  const charCount = document.getElementById('charCount');

  // autosize + count
  function updateCount(){
    if(!pesan || !charCount) return;
    charCount.textContent = (pesan.value || '').length;
    pesan.style.height = 'auto';
    pesan.style.height = Math.min(pesan.scrollHeight, 300) + 'px';
  }
  pesan?.addEventListener('input', updateCount);
  updateCount();

  // chips -> fill subjek cepat
  document.querySelectorAll('.chip').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.chip').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      if(subjek){
        subjek.value = btn.dataset.chip || '';
        subjek.dispatchEvent(new Event('input'));
      }
      if(pesan) pesan.focus();
    });
  });

  // validation
  form?.addEventListener('submit', (e) => {
    [nama, email, pesan].forEach(el => el?.classList.remove('is-invalid'));
    let ok = true;

    if(!nama.value.trim()){ nama.classList.add('is-invalid'); ok = false; }
    if(!email.value.trim()){ email.classList.add('is-invalid'); ok = false; }
    if(!pesan.value.trim()){ pesan.classList.add('is-invalid'); ok = false; }

    if(!ok){
      e.preventDefault();
      form.querySelector('.is-invalid')?.focus();
    }
  });

  // copy WA
  const copyBtn = document.getElementById('copyWaBtn');
  const toast = document.getElementById('copyToast');
  copyBtn?.addEventListener('click', async () => {
    const val = '+62 812-7540-3737';
    try{
      await navigator.clipboard.writeText(val);
    }catch(e){
      const temp = document.createElement('input');
      temp.value = val;
      document.body.appendChild(temp);
      temp.select();
      document.execCommand('copy');
      temp.remove();
    }
    toast?.classList.add('show');
    setTimeout(()=> toast?.classList.remove('show'), 1600);
  });
});
</script>
@endsection
