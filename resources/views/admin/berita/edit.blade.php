@extends('admin.layouts.app')

@section('title', 'Edit Berita')

@section('content')
<style>
  :root{
    --pri:#2563eb; --text:#0f172a; --muted:#64748b; --line:rgba(15,23,42,.12);
    --card:#fff; --r:16px; --shadow:0 14px 40px rgba(2,6,23,.08);
  }
  .adm-wrap{padding:18px 18px 28px}
  .adm-container{max-width:980px;margin:0 auto}
  .adm-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin:6px 0 16px}
  .adm-title{margin:0;font-size:28px;letter-spacing:-.5px;font-weight:900;color:var(--text)}
  .adm-sub{margin:2px 0 0;color:var(--muted);font-weight:700;font-size:13px}
  .adm-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow)}
  .adm-card-body{padding:18px}
  .field{display:flex;flex-direction:column;gap:8px;margin-bottom:12px}
  .label{font-weight:900;color:var(--text);font-size:14px}
  .input,.textarea,.file{
    width:100%;
    border:1px solid rgba(15,23,42,.14);
    border-radius:14px;
    padding:12px 12px;
    outline:none;
    background:#fff;
    font-weight:700;
    transition:.2s;
  }
  .textarea{min-height:140px;resize:vertical;line-height:1.7}
  .input:focus,.textarea:focus,.file:focus{
    border-color:rgba(37,99,235,.55);
    box-shadow:0 0 0 4px rgba(37,99,235,.14);
  }
  .btnrow{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px}
  .btnx{
    display:inline-flex;align-items:center;justify-content:center;gap:10px;
    padding:10px 14px;border-radius:999px;border:1px solid transparent;
    font-weight:900;text-decoration:none;cursor:pointer;transition:.2s;
  }
  .btnx-primary{background:var(--pri);color:#fff}
  .btnx-primary:hover{transform:translateY(-1px);filter:brightness(.98)}
  .btnx-ghost{background:#fff;border-color:rgba(15,23,42,.14);color:var(--text)}
  .btnx-ghost:hover{transform:translateY(-1px);border-color:rgba(15,23,42,.22)}
  .thumb{width:160px;height:100px;object-fit:cover;border-radius:14px;border:1px solid rgba(15,23,42,.10);display:block}
  .hint{font-size:12px;color:var(--muted);font-weight:800;margin-top:6px}
</style>

<div class="adm-wrap">
  <div class="adm-container">

    <div class="adm-head">
      <div>
        <h1 class="adm-title">Edit Berita</h1>
        <div class="adm-sub">Perbarui judul, ringkasan, dan foto berita.</div>
      </div>
      <a href="{{ route('admin.berita.index') }}" class="btnx btnx-ghost">← Kembali</a>
    </div>

    <div class="adm-card">
      <div class="adm-card-body">
        <form action="{{ route('admin.berita.update',$beritum->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="field">
            <label class="label" for="judul">Judul Berita</label>
            <input id="judul" type="text" name="judul" class="input"
              value="{{ old('judul',$beritum->judul) }}">
          </div>

          <div class="field">
            <label class="label" for="ringkas">Ringkasan</label>
            <textarea id="ringkas" name="ringkas" class="textarea">{{ old('ringkas',$beritum->ringkas) }}</textarea>
          </div>

          <div class="field">
            <label class="label" for="foto">Foto (opsional)</label>

            @if($beritum->foto)
              <img class="thumb" src="{{ asset('storage/'.$beritum->foto) }}" alt="Foto lama">
              <div class="hint">Foto saat ini. Upload baru jika ingin mengganti.</div>
            @else
              <div class="hint">Belum ada foto. Upload jika ingin menambahkan.</div>
            @endif

            <input id="foto" type="file" name="foto" class="file" accept="image/*">
          </div>

          <div class="btnrow">
            <button class="btnx btnx-primary" type="submit">Update</button>
            <a href="{{ route('admin.berita.index') }}" class="btnx btnx-ghost">Batal</a>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>
@endsection
