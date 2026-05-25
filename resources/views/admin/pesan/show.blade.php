@extends('admin.layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<style>
  .wrap{max-width:980px;margin:24px auto;padding:0 18px;}
  .card{background:#fff;border:1px solid rgba(0,0,0,.08);border-radius:16px;overflow:hidden}
  .head{padding:18px;border-bottom:1px solid rgba(0,0,0,.06)}
  .title{margin:0;font-weight:900;font-size:1.3rem}
  .muted{color:#667085}
  .body{padding:18px}
  .row{display:grid;grid-template-columns:160px 1fr;gap:10px;padding:10px 0;border-bottom:1px solid rgba(0,0,0,.06)}
  .row:last-child{border-bottom:0}
  .lbl{font-weight:900}
  .msg{white-space:pre-wrap;line-height:1.8;background:#f8fafc;border:1px solid rgba(0,0,0,.06);padding:14px;border-radius:14px}
  .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
  .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:999px;text-decoration:none;font-weight:900;border:1px solid rgba(0,0,0,.12);background:#fff;color:#111}
  .btn:hover{border-color:rgba(245,130,32,.35)}
  .btn-primary{background:linear-gradient(135deg,#F58220,#FF9A3D);border-color:transparent;color:#111}
</style>

<div class="wrap">
  <div class="card">
    <div class="head">
      <h1 class="title">Detail Pesan</h1>
      <div class="muted">Dikirim: {{ $contact->created_at->format('d M Y, H:i') }}</div>
    </div>

    <div class="body">
      <div class="row">
        <div class="lbl">Nama</div>
        <div>{{ $contact->nama }}</div>
      </div>
      <div class="row">
        <div class="lbl">Email</div>
        <div><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></div>
      </div>
      <div class="row">
        <div class="lbl">WhatsApp</div>
        <div>{{ $contact->hp ?: '—' }}</div>
      </div>
      <div class="row">
        <div class="lbl">Subjek</div>
        <div>{{ $contact->subjek ?: '—' }}</div>
      </div>

      <div style="margin-top:14px;">
        <div class="lbl" style="margin-bottom:8px;">Pesan</div>
        <div class="msg">{{ $contact->pesan }}</div>
      </div>

      <div class="actions">
        <a class="btn" href="{{ route('admin.pesan.index') }}">← Kembali</a>

        @if($contact->hp)
          <a class="btn btn-primary" target="_blank" rel="noopener"
             href="https://wa.me/{{ preg_replace('/\D+/', '', $contact->hp) }}?text={{ urlencode('Assalamu\'alaikum, terima kasih sudah menghubungi kami.') }}">
            Balas via WhatsApp
          </a>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
