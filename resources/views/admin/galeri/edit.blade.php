@extends('admin.layouts.app')

@section('content')
<style>
  :root{
    --pri:#2563eb; --text:#0f172a; --muted:#64748b; --line:rgba(15,23,42,.12);
    --card:#fff; --r:16px; --shadow:0 14px 40px rgba(2,6,23,.08);
  }
  .adm-wrap{padding:18px 18px 28px}
  .adm-container{max-width:820px;margin:0 auto}
  .adm-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin:6px 0 16px}
  .adm-title{margin:0;font-size:28px;letter-spacing:-.5px;font-weight:900;color:var(--text)}
  .adm-sub{margin:2px 0 0;color:var(--muted);font-weight:700;font-size:13px}
  .adm-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--shadow)}
  .adm-card-body{padding:18px}
  .field{display:flex;flex-direction:column;gap:8px;margin-bottom:12px}
  .label{font-weight:900;color:var(--text);font-size:14px}
  .input,.textarea,.file{
    width:100%;border:1px solid rgba(15,23,42,.14);border-radius:14px;padding:12px 12px;outline:none;background:#fff;font-weight:700;transition:.2s;
  }
  .textarea{min-height:140px;resize:vertical;line-height:1.7}
  .input:focus,.textarea:focus,.file:focus{border-color:rgba(37,99,235,.55);box-shadow:0 0 0 4px rgba(37,99,235,.14)}
  .thumb{width:200px;height:120px;object-fit:cover;border-radius:14px;border:1px solid rgba(15,23,42,.10);display:block}
  .hint{font-size:12px;color:var(--muted);font-weight:800;margin-top:6px}
  .btnrow{display:flex;flex-wrap:wrap;gap:10px;margin-top:6px}
  .btnx{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:10px 14px;border-radius:999px;border:1px solid transparent;font-weight:900;text-decoration:none;cursor:pointer;transition:.2s}
  .btnx-primary{background:var(--pri);color:#fff}
  .btnx-primary:hover{transform:translateY(-1px);filter:brightness(.98)}
  .btnx-ghost{background:#fff;border-color:rgba(15,23,42,.14);color:var(--text)}
  .btnx-ghost:hover{transform:translateY(-1px);border-color:rgba(15,23,42,.22)}
</style>

<div class="adm-wrap">
  <div class="adm-container">

    <div class="adm-head">
      <div>
        <h1 class="adm-title">Edit Galeri</h1>
        <div class="adm-sub">Perbarui judul, deskripsi, dan gambar galeri.</div>
      </div>
      <a href="{{ route('admin.galeri.index') }}" class="btnx btnx-ghost">← Kembali</a>
    </div>

    <div class="adm-card">
      <div class="adm-card-body">
        <form method="POST" action="{{ route('admin.galeri.update', $galeri->id) }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="field">
            <label class="label" for="judul">Judul</label>
            <input id="judul" type="text" name="judul" class="input" value="{{ old('judul', $galeri->judul) }}" placeholder="Judul foto" required>
          </div>

          <div class="field">
            <label class="label" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="textarea" placeholder="Deskripsi singkat...">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
          </div>

          <div class="field">
            <label class="label">Gambar Saat Ini</label>
            <img class="thumb" src="{{ asset('storage/'.$galeri->gambar) }}" alt="Gambar saat ini" onerror="this.onerror=null;this.src='{{ asset('foto/news-default.jpg') }}';">
            <div class="hint">Ini adalah gambar yang sedang digunakan.</div>
          </div>

          <div class="field">
            <label class="label" for="gambar">Ganti Gambar (opsional)</label>
            <input id="gambar" type="file" name="gambar" class="file" accept="image/*">
            <div class="hint">Kosongkan jika tidak ingin mengganti gambar. Rekomendasi 1200×700px, JPG/PNG.</div>
          </div>

          <div class="btnrow">
            <button type="submit" class="btnx btnx-primary">Update</button>
            <a href="{{ route('admin.galeri.index') }}" class="btnx btnx-ghost">Batal</a>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>
@endsection
